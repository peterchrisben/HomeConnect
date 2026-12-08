<?php

declare(strict_types=1);

include_once __DIR__ . '/stubs/GlobalStubs.php';
include_once __DIR__ . '/stubs/KernelStubs.php';
include_once __DIR__ . '/stubs/ModuleStubs.php';
include_once __DIR__ . '/stubs/ConstantStubs.php';
include_once __DIR__ . '/stubs/MessageStubs.php';

use PHPUnit\Framework\TestCase;

/**
 * Two kinds of log entries a washer produced again and again (08.12.2026):
 *
 * - "Event:{...LaundryCare.Washer.Event.IDos1FillLevelPoor...}" (KL_NOTIFY): the i-Dos
 *   fill level warning had no description, so its raw data was logged on every repeat.
 * - "Waschmaschine (RefreshActiveProgramOptions1): Warning: Program currently not
 *   available": while a program runs the API answers programs/available/<key> with an
 *   error. The description was echoed inside the one-shot timer, which Symcon turns into
 *   a log warning.
 *
 * The event structure is taken from the log line (haId replaced by the fixture). Only the
 * description "Program currently not available" is known from the log, the error key in
 * the fixture is an assumption - the module does not depend on it.
 */
class HomeConnectLogNoiseTest extends TestCase
{
    private const DEVICE_GUID = '{F29DF312-A62E-9989-1F1A-0D1E1D171AD3}';
    private const WASHER_HAID = 'BOSCH-WNC254A40-XYZ';
    private const DRYER_HAID = 'BOSCH-WTX87E90-68A40E44C6B9';
    private const COTTON_AVAILABLE = 'homeappliances/' . self::DRYER_HAID . '/programs/available/LaundryCare.Dryer.Program.Cotton';
    private const IDOS_EVENT = '{"haId":"' . self::WASHER_HAID . '","items":[{"handling":"acknowledge","key":"LaundryCare.Washer.Event.IDos1FillLevelPoor","level":"warning","timestamp":1796479140,"value":"BSH.Common.EnumType.EventPresentState.Present"}]}';

    protected function setUp(): void
    {
        //Reset
        IPS\Kernel::reset();

        //Register our core stubs for testing
        IPS\ModuleLoader::loadLibrary(__DIR__ . '/stubs/CoreStubs/library.json');

        //Register io stubs for testing - sse client
        IPS\ModuleLoader::loadLibrary(__DIR__ . '/stubs/IOStubs/library.json');

        //Register our library we need for testing
        IPS\ModuleLoader::loadLibrary(__DIR__ . '/../library.json');

        parent::setUp();
    }

    public function testIDosEventHasNameAndDescriptionAndIsNotLogged()
    {
        $washer = $this->createDevice(self::WASHER_HAID, 'WasherDryer', '');
        $intf = IPS\InstanceManager::getInstanceInterface($washer);

        $intf->ReceiveData($this->event(self::IDOS_EVENT));

        $eventID = IPS_GetObjectIDByIdent('Event', $washer);
        $this->assertSame('LaundryCare.Washer.Event.IDos1FillLevelPoor', GetValue($eventID));
        $this->assertSame('i-Dos 1 Fill Level Low', $this->associationName($eventID));
        $this->assertStringContainsString('Please refill i-Dos 1', GetValue(IPS_GetObjectIDByIdent('EventDescription', $washer)));
        $this->assertCount(0, $this->logMessages($washer));
    }

    /**
     * Installations that received the event before this build have the name the fallback
     * built from the key. It is replaced by the proper name - a name the user changed is not.
     */
    public function testFallbackNameFromEarlierBuildIsReplaced()
    {
        IPS_CreateVariableProfile('HomeConnect.Event.WasherDryer', VARIABLETYPE_STRING);
        IPS_SetVariableProfileAssociation('HomeConnect.Event.WasherDryer', 'LaundryCare.Washer.Event.IDos1FillLevelPoor', 'IDos 1 Fill Level Poor', '', -1);
        IPS_SetVariableProfileAssociation('HomeConnect.Event.WasherDryer', 'LaundryCare.Washer.Event.IDos2FillLevelPoor', 'Waschmittel nachfüllen', '', -1);

        $washer = $this->createDevice(self::WASHER_HAID, 'WasherDryer', '');
        $intf = IPS\InstanceManager::getInstanceInterface($washer);
        $eventID = IPS_GetObjectIDByIdent('Event', $washer);

        $intf->ReceiveData($this->event(self::IDOS_EVENT));
        $this->assertSame('i-Dos 1 Fill Level Low', $this->associationName($eventID));

        $intf->ReceiveData($this->event(str_replace('IDos1', 'IDos2', self::IDOS_EVENT)));
        $this->assertSame('Waschmittel nachfüllen', $this->associationName($eventID));
    }

    public function testUnknownEventIsLoggedOnlyOnce()
    {
        $washer = $this->createDevice(self::WASHER_HAID, 'WasherDryer', '');
        $intf = IPS\InstanceManager::getInstanceInterface($washer);

        //Not a real Home Connect key: stands for any event the module does not know yet.
        $unknown = str_replace('IDos1FillLevelPoor', 'SomeFutureEvent', self::IDOS_EVENT);
        $intf->ReceiveData($this->event($unknown));
        $intf->ReceiveData($this->event($unknown));
        $intf->ReceiveData($this->event($unknown));

        $messages = $this->logMessages($washer);
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('LaundryCare.Washer.Event.SomeFutureEvent', $messages[0]['Message']);
        $this->assertSame('Some Future Event', $this->associationName(IPS_GetObjectIDByIdent('Event', $washer)));
    }

    /**
     * The ActiveProgram event arms the one-shot timer RefreshActiveProgramOptions. The
     * stubs run its script right away but swallow the output, so the test calls the
     * action the timer runs directly.
     */
    public function testProgramNotAvailableWhileRunningIsNotEchoedFromTimer()
    {
        $dryer = $this->createDevice(self::DRYER_HAID, 'Dryer', 'Cotton');
        $intf = IPS\InstanceManager::getInstanceInterface($dryer);
        $this->cloud($dryer)->responseVariants[self::COTTON_AVAILABLE] = 'not-available';
        $intf->ReceiveData($this->activeProgramEvent());
        $this->assertSame('LaundryCare.Dryer.Program.Cotton', GetValue(IPS_GetObjectIDByIdent('ActiveProgram', $dryer)));

        ob_start();
        $intf->RequestAction('RefreshActiveProgramOptions', '');
        $this->assertSame('', ob_get_clean(), 'Output of a timer ends up in the Symcon log as warning');
    }

    public function testScriptCallStillReportsErrors()
    {
        $dryer = $this->createDevice(self::DRYER_HAID, 'Dryer', 'Cotton');
        $intf = IPS\InstanceManager::getInstanceInterface($dryer);
        $this->cloud($dryer)->responseVariants[self::COTTON_AVAILABLE] = 'not-available';
        $intf->ReceiveData($this->activeProgramEvent());

        //A script calling the public function directly still gets the description.
        ob_start();
        $intf->RequestDataFromParent(self::COTTON_AVAILABLE);
        $this->assertSame('Program currently not available', ob_get_clean());

        //The flag does not stick after a reporting call.
        ob_start();
        $intf->RequestAction('RefreshActiveProgramOptions', '');
        $this->assertSame('', ob_get_clean());
    }

    private function createDevice(string $haID, string $deviceType, string $selectedProgram): int
    {
        $device = IPS_CreateInstance(self::DEVICE_GUID);
        $parent = IPS_GetInstance($device)['ConnectionID'];
        IPS\InstanceManager::getInstanceInterface($parent)->selectedProgram = $selectedProgram;
        IPS\InstanceManager::setStatus($parent, IS_ACTIVE);

        IPS_SetProperty($device, 'HaID', $haID);
        IPS_SetProperty($device, 'DeviceType', $deviceType);
        //Fixtures without programs/selected only warn about the missing file.
        @IPS_ApplyChanges($device);

        return $device;
    }

    private function cloud(int $device)
    {
        return IPS\InstanceManager::getInstanceInterface(IPS_GetInstance($device)['ConnectionID']);
    }

    private function logMessages(int $device): array
    {
        return IPS\LogServer::getLogMessages(strval($device));
    }

    /**
     * Name of the profile association matching the current value (the stubs do not
     * resolve profiles in GetValueFormatted, names stay English, see locale.json).
     */
    private function associationName(int $variableID): string
    {
        $variable = IPS_GetVariable($variableID);
        foreach (IPS_GetVariableProfile($variable['VariableProfile'])['Associations'] as $association) {
            if ($association['Value'] === $variable['VariableValue']) {
                return $association['Name'];
            }
        }
        return '-';
    }

    private function activeProgramEvent(): string
    {
        return $this->event('{"haId":"' . self::DRYER_HAID . '","items":[{"handling":"none","key":"BSH.Common.Root.ActiveProgram","value":"LaundryCare.Dryer.Program.Cotton","level":"hint"}]}', 'NOTIFY');
    }

    private function event(string $data, string $type = 'EVENT'): string
    {
        return json_encode(['Event' => $type, 'Data' => $data, 'ID' => json_decode($data, true)['haId']]);
    }
}
