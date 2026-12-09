<?php

declare(strict_types=1);

include_once __DIR__ . '/stubs/GlobalStubs.php';
include_once __DIR__ . '/stubs/KernelStubs.php';
include_once __DIR__ . '/stubs/ModuleStubs.php';
include_once __DIR__ . '/stubs/ConstantStubs.php';
include_once __DIR__ . '/stubs/MessageStubs.php';

use PHPUnit\Framework\TestCase;

/**
 * After a module update during a wash (09.12.2026) nothing changed until the next
 * program: "Initialize Device" only read options while the appliance was Ready.
 *
 * - "Initialize Device" during a run reads the running program.
 * - A running program the API does not list under programs/available (favorite, or a
 *   washer answering "Program currently not available") takes options, values and
 *   displayvalues from programs/active.
 */
class HomeConnectRunningRefreshTest extends TestCase
{
    private const DEVICE_GUID = '{F29DF312-A62E-9989-1F1A-0D1E1D171AD3}';
    private const WASHER_HAID = 'BOSCH-WNC254A40-XYZ';
    private const DRYER_HAID = 'BOSCH-WTX87E90-68A40E44C6B9';
    private const FAVORITE = 'BSH.Common.Program.Favorite.001';
    private const SPIN_PROFILE = 'HomeConnect.WasherDryer.Option.SpinSpeed';
    private const RPM1000 = 'LaundryCare.Washer.EnumType.SpinSpeed.RPM1000';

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

    public function testInitializeDuringRunningFavoriteUpdatesOptions()
    {
        $washer = $this->createDevice(self::WASHER_HAID, 'WasherDryer', 'Favorite001');
        $intf = IPS\InstanceManager::getInstanceInterface($washer);
        $intf->RequestAction('RefreshSelectedProgram', '');

        //State an earlier build left behind: snippet name and an action on a forecast.
        IPS_SetVariableProfileAssociation(self::SPIN_PROFILE, self::RPM1000, 'RPM1000', '', -1);
        $energyID = IPS_GetObjectIDByIdent('OptionEnergyForecast', $washer);
        IPS\VariableManager::setVariableAction($energyID, $washer);

        //The wash is running.
        $this->cloud($washer)->responseVariants['homeappliances/' . self::WASHER_HAID . '/status'] = 'running';
        $this->receive($washer, self::WASHER_HAID, 'BSH.Common.Root.ActiveProgram', self::FAVORITE);
        SetValue(IPS_GetObjectIDByIdent('OptionSpinSpeed', $washer), '');

        ob_start();
        $intf->InitializeDevice();
        $this->assertSame('', ob_get_clean());

        $this->assertSame('BSH.Common.EnumType.OperationState.Run', GetValue(IPS_GetObjectIDByIdent('OperationState', $washer)));
        $this->assertContains('homeappliances/' . self::WASHER_HAID . '/programs/active', $this->cloud($washer)->getRequests);
        $this->assertSame('1000 U/min', $this->associationName(self::SPIN_PROFILE, self::RPM1000));
        $this->assertSame(self::RPM1000, GetValue(IPS_GetObjectIDByIdent('OptionSpinSpeed', $washer)));
        $this->assertSame(0, IPS_GetVariable($energyID)['VariableAction']);

        //Progress and remaining time go to their status variables, not to option variables.
        $this->assertFalse(@IPS_GetObjectIDByIdent('OptionRemainingProgramTime', $washer));
        $this->assertSame(13380, GetValue(IPS_GetObjectIDByIdent('RemainingProgramTime', $washer)));
    }

    /** Build 40 created OptionRemainingProgramTime next to the status variable. */
    public function testMisplacedStatusOptionOfBuild40IsRemoved()
    {
        $washer = $this->createDevice(self::WASHER_HAID, 'WasherDryer', 'Favorite001');
        $misplaced = IPS_CreateVariable(VARIABLETYPE_INTEGER);
        IPS_SetParent($misplaced, $washer);
        IPS_SetIdent($misplaced, 'OptionRemainingProgramTime');
        $archive = IPS_CreateInstance('{43192F0B-135B-4CE7-A0A7-1475603F3060}');
        $archived = IPS_CreateVariable(VARIABLETYPE_INTEGER);
        IPS_SetParent($archived, $washer);
        IPS_SetIdent($archived, 'OptionProgramProgress');
        AC_SetLoggingStatus($archive, $archived, true);

        @IPS_ApplyChanges($washer);

        $this->assertFalse(IPS_VariableExists($misplaced));
        $this->assertTrue(IPS_VariableExists($archived));
    }

    public function testRunningProgramNotAvailableFallsBackToActiveProgram()
    {
        $dryer = $this->createDevice(self::DRYER_HAID, 'Dryer', 'Cotton');
        $cloud = $this->cloud($dryer);
        $cloud->responseVariants['homeappliances/' . self::DRYER_HAID . '/programs/available/LaundryCare.Dryer.Program.Cotton'] = 'not-available';
        $this->receive($dryer, self::DRYER_HAID, 'BSH.Common.Root.ActiveProgram', 'LaundryCare.Dryer.Program.Cotton');
        SetValue(IPS_GetObjectIDByIdent('OptionDryingTarget', $dryer), 'LaundryCare.Dryer.EnumType.DryingTarget.IronDry');
        $cloud->getRequests = [];

        ob_start();
        IPS\InstanceManager::getInstanceInterface($dryer)->RequestAction('RefreshActiveProgramOptions', '');
        $this->assertSame('', ob_get_clean());

        $this->assertContains('homeappliances/' . self::DRYER_HAID . '/programs/active', $cloud->getRequests);
        $this->assertSame('LaundryCare.Dryer.EnumType.DryingTarget.CupboardDry', GetValue(IPS_GetObjectIDByIdent('OptionDryingTarget', $dryer)));
    }

    public function testAvailableProgramNeedsNoActiveLookup()
    {
        $dryer = $this->createDevice(self::DRYER_HAID, 'Dryer', 'Cotton');
        $cloud = $this->cloud($dryer);
        $this->receive($dryer, self::DRYER_HAID, 'BSH.Common.Root.ActiveProgram', 'LaundryCare.Dryer.Program.Cotton');
        $cloud->getRequests = [];

        IPS\InstanceManager::getInstanceInterface($dryer)->RequestAction('RefreshActiveProgramOptions', '');

        $this->assertNotContains('homeappliances/' . self::DRYER_HAID . '/programs/active', $cloud->getRequests);
    }

    private function createDevice(string $haID, string $deviceType, string $selectedProgram): int
    {
        $device = IPS_CreateInstance(self::DEVICE_GUID);
        $parent = IPS_GetInstance($device)['ConnectionID'];
        IPS\InstanceManager::getInstanceInterface($parent)->selectedProgram = $selectedProgram;
        IPS\InstanceManager::setStatus($parent, IS_ACTIVE);

        IPS_SetProperty($device, 'HaID', $haID);
        IPS_SetProperty($device, 'DeviceType', $deviceType);
        @IPS_ApplyChanges($device);

        return $device;
    }

    private function cloud(int $device)
    {
        return IPS\InstanceManager::getInstanceInterface(IPS_GetInstance($device)['ConnectionID']);
    }

    private function receive(int $device, string $haID, string $key, string $value): void
    {
        $data = json_encode(['haId' => $haID, 'items' => [['handling' => 'none', 'key' => $key, 'level' => 'hint', 'value' => $value]]]);
        //The stubs run the one-shot refresh timer right away; its output is swallowed.
        @IPS\InstanceManager::getInstanceInterface($device)->ReceiveData(json_encode(['Event' => 'NOTIFY', 'Data' => $data, 'ID' => $haID]));
    }

    private function associationName(string $profileName, string $value): string
    {
        foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
            if ($association['Value'] === $value) {
                return $association['Name'];
            }
        }
        return '-';
    }
}
