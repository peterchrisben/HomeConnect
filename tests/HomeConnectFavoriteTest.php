<?php

declare(strict_types=1);

include_once __DIR__ . '/stubs/GlobalStubs.php';
include_once __DIR__ . '/stubs/KernelStubs.php';
include_once __DIR__ . '/stubs/ModuleStubs.php';
include_once __DIR__ . '/stubs/ConstantStubs.php';
include_once __DIR__ . '/stubs/MessageStubs.php';

use PHPUnit\Framework\TestCase;

/**
 * Favorite programs of a washer (debug 09.12.2026): programs/selected and programs/active
 * report BSH.Common.Program.Favorite.001 with its options and displayvalues, but
 * programs/available/BSH.Common.Program.Favorite.001 always answers
 * "Program not supported" (SDK.Error.UnsupportedProgram). The fixtures are shortened
 * copies of the real answers.
 *
 * - No programs/available lookup for favorites (it can only fail and costs rate limit).
 * - String options show the displayvalue ("1000 U/min") instead of the key snippet
 *   ("RPM1000"); a snippet name created earlier is replaced.
 * - A running favorite takes its options from programs/active.
 */
class HomeConnectFavoriteTest extends TestCase
{
    private const DEVICE_GUID = '{F29DF312-A62E-9989-1F1A-0D1E1D171AD3}';
    private const HAID = 'BOSCH-WNC254A40-XYZ';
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

    public function testSelectedFavoriteUsesDisplayValuesWithoutAvailableLookup()
    {
        $washer = $this->createWasher();
        $cloud = $this->cloud($washer);
        $cloud->selectedProgram = 'Favorite001';
        $cloud->getRequests = [];

        $this->receive($washer, 'BSH.Common.Root.SelectedProgram', self::FAVORITE);
        IPS\InstanceManager::getInstanceInterface($washer)->RequestAction('RefreshSelectedProgram', '');

        $this->assertSame(self::FAVORITE, GetValue(IPS_GetObjectIDByIdent('SelectedProgram', $washer)));
        $this->assertSame('1000 U/min', $this->associationName(self::SPIN_PROFILE, self::RPM1000));
        $this->assertSame('+3 Spülgänge', $this->associationName('HomeConnect.WasherDryer.Option.RinsePlus', 'LaundryCare.Washer.EnumType.RinsePlus.Plus3'));
        $this->assertSame('30°C', $this->associationName('HomeConnect.WasherDryer.Option.Temperature', 'LaundryCare.Washer.EnumType.Temperature.GC30'));
        $this->assertTrue(GetValue(IPS_GetObjectIDByIdent('OptionLessIroning', $washer)));
        $this->assertSame([], $this->favoriteLookups($cloud));
    }

    public function testSnippetNameFromEarlierBuildIsReplacedButUserNameKept()
    {
        IPS_CreateVariableProfile(self::SPIN_PROFILE, VARIABLETYPE_STRING);
        IPS_SetVariableProfileAssociation(self::SPIN_PROFILE, self::RPM1000, 'RPM1000', '', -1);
        IPS_CreateVariableProfile('HomeConnect.WasherDryer.Option.Temperature', VARIABLETYPE_STRING);
        IPS_SetVariableProfileAssociation('HomeConnect.WasherDryer.Option.Temperature', 'LaundryCare.Washer.EnumType.Temperature.GC30', '30 Grad', '', -1);

        $washer = $this->createWasher();
        $this->cloud($washer)->selectedProgram = 'Favorite001';
        IPS\InstanceManager::getInstanceInterface($washer)->RequestAction('RefreshSelectedProgram', '');

        $this->assertSame('1000 U/min', $this->associationName(self::SPIN_PROFILE, self::RPM1000));
        $this->assertSame('30 Grad', $this->associationName('HomeConnect.WasherDryer.Option.Temperature', 'LaundryCare.Washer.EnumType.Temperature.GC30'));
    }

    public function testRunningFavoriteTakesOptionsFromActiveProgram()
    {
        $washer = $this->createWasher();
        $cloud = $this->cloud($washer);
        $cloud->getRequests = [];

        $this->receive($washer, 'BSH.Common.Root.ActiveProgram', self::FAVORITE);
        ob_start();
        IPS\InstanceManager::getInstanceInterface($washer)->RequestAction('RefreshActiveProgramOptions', '');
        $this->assertSame('', ob_get_clean());

        $this->assertContains('homeappliances/' . self::HAID . '/programs/active', $cloud->getRequests);
        $this->assertSame([], $this->favoriteLookups($cloud));
        $this->assertNotFalse(@IPS_GetObjectIDByIdent('OptionSpinSpeed', $washer));
        $this->assertNotFalse(@IPS_GetObjectIDByIdent('OptionBaseProgram', $washer));
    }

    public function testForecastsHaveNoAction()
    {
        $washer = $this->createWasher();
        $this->cloud($washer)->selectedProgram = 'Favorite001';
        $intf = IPS\InstanceManager::getInstanceInterface($washer);
        $intf->RequestAction('RefreshSelectedProgram', '');

        $this->assertSame(0, IPS_GetVariable(IPS_GetObjectIDByIdent('OptionEnergyForecast', $washer))['VariableAction']);
        $this->assertSame(0, IPS_GetVariable(IPS_GetObjectIDByIdent('OptionWaterForecast', $washer))['VariableAction']);
        $this->assertSame(0, IPS_GetVariable(IPS_GetObjectIDByIdent('OptionBaseProgram', $washer))['VariableAction']);
        $this->assertSame($washer, IPS_GetVariable(IPS_GetObjectIDByIdent('OptionSpinSpeed', $washer))['VariableAction']);

        //A script writing it anyway gets a message, nothing is sent.
        $cloud = $this->cloud($washer);
        $cloud->putRequests = [];
        ob_start();
        $intf->RequestAction('OptionEnergyForecast', 50);
        $this->assertSame('This value is reported by the appliance and cannot be changed', ob_get_clean());
        $this->assertSame([], $cloud->putRequests);
    }

    /** Variables of earlier builds had an action - it is removed. */
    public function testActionOfEarlierBuildIsRemoved()
    {
        $washer = $this->createWasher();
        $this->cloud($washer)->selectedProgram = 'Favorite001';
        $intf = IPS\InstanceManager::getInstanceInterface($washer);
        $intf->RequestAction('RefreshSelectedProgram', '');
        $variableID = IPS_GetObjectIDByIdent('OptionWaterForecast', $washer);
        IPS\VariableManager::setVariableAction($variableID, $washer);

        $intf->RequestAction('RefreshSelectedProgram', '');

        $this->assertSame(0, IPS_GetVariable($variableID)['VariableAction']);
    }

    /** Without a fixture for it the lookup fails here - the fallback is in HomeConnectRunningRefreshTest. */
    public function testNormalProgramStillUsesAvailableLookup()
    {
        $washer = $this->createWasher();
        $cloud = $this->cloud($washer);
        $cloud->getRequests = [];

        $this->receive($washer, 'BSH.Common.Root.ActiveProgram', 'LaundryCare.WasherDryer.Program.Cotton');
        @IPS\InstanceManager::getInstanceInterface($washer)->RequestAction('RefreshActiveProgramOptions', '');

        $this->assertContains('homeappliances/' . self::HAID . '/programs/available/LaundryCare.WasherDryer.Program.Cotton', $cloud->getRequests);
    }

    private function createWasher(): int
    {
        $washer = IPS_CreateInstance(self::DEVICE_GUID);
        $parent = IPS_GetInstance($washer)['ConnectionID'];
        IPS\InstanceManager::setStatus($parent, IS_ACTIVE);

        IPS_SetProperty($washer, 'HaID', self::HAID);
        IPS_SetProperty($washer, 'DeviceType', 'WasherDryer');
        //The fixture has no programs/selected without a program - only a missing-file warning.
        @IPS_ApplyChanges($washer);

        return $washer;
    }

    private function cloud(int $device)
    {
        return IPS\InstanceManager::getInstanceInterface(IPS_GetInstance($device)['ConnectionID']);
    }

    private function receive(int $device, string $key, string $value): void
    {
        $data = json_encode(['haId' => self::HAID, 'items' => [['handling' => 'none', 'key' => $key, 'level' => 'hint', 'value' => $value]]]);
        //The stubs run the one-shot refresh timer right away; its output is swallowed.
        @IPS\InstanceManager::getInstanceInterface($device)->ReceiveData(json_encode(['Event' => 'NOTIFY', 'Data' => $data, 'ID' => self::HAID]));
    }

    private function favoriteLookups($cloud): array
    {
        return array_values(array_filter($cloud->getRequests, function ($endpoint)
        {
            return strpos($endpoint, 'programs/available/' . self::FAVORITE) !== false;
        }));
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
