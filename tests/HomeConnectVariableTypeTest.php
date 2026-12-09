<?php

declare(strict_types=1);

include_once __DIR__ . '/stubs/GlobalStubs.php';
include_once __DIR__ . '/stubs/KernelStubs.php';
include_once __DIR__ . '/stubs/ModuleStubs.php';
include_once __DIR__ . '/stubs/ConstantStubs.php';
include_once __DIR__ . '/stubs/MessageStubs.php';

use PHPUnit\Framework\TestCase;

/**
 * Option variables of a washer created in 2024 are String although the API reports the
 * options as Boolean today: they show "False"/"True" (08.12.2026). Existing variables are
 * never re-typed, so they stay that way. The module lists them in the configuration form
 * and recreates them on request - archived ones are kept.
 *
 * The old build is simulated with the dishwasher fixtures: OptionHalfLoad is Boolean
 * ("type": "Boolean") in programs/available/Auto2 and is replaced by a String variable.
 */
class HomeConnectVariableTypeTest extends TestCase
{
    private const DEVICE_GUID = '{F29DF312-A62E-9989-1F1A-0D1E1D171AD3}';
    private const ARCHIVE_GUID = '{43192F0B-135B-4CE7-A0A7-1475603F3060}';
    private const HAID = '015070396331014803';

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

    public function testCurrentVariablesAreNotListed()
    {
        $dishwasher = $this->createDishwasher();

        $this->assertSame(VARIABLETYPE_BOOLEAN, IPS_GetVariable(IPS_GetObjectIDByIdent('OptionHalfLoad', $dishwasher))['VariableType']);
        $this->assertNull($this->mismatchPanel($dishwasher));
    }

    public function testOutdatedVariableIsListedButNotTouched()
    {
        $dishwasher = $this->createDishwasher();
        $oldID = $this->replaceWithStringVariable($dishwasher, 'OptionHalfLoad');

        $this->refreshOptions($dishwasher);

        //Kept as it is - silently recreating it would break links and scripts.
        $this->assertSame($oldID, IPS_GetObjectIDByIdent('OptionHalfLoad', $dishwasher));
        $this->assertSame(VARIABLETYPE_STRING, IPS_GetVariable($oldID)['VariableType']);

        $rows = $this->mismatchRows($dishwasher);
        $this->assertCount(1, $rows);
        $this->assertSame($oldID, $rows[0]['ID']);
        $this->assertSame('String', $rows[0]['Current']);
        $this->assertSame('Boolean', $rows[0]['Expected']);
        $this->assertSame('', $rows[0]['Archive']);
    }

    public function testRecreateGivesTheCurrentType()
    {
        $dishwasher = $this->createDishwasher();
        $oldID = $this->replaceWithStringVariable($dishwasher, 'OptionHalfLoad');
        $this->refreshOptions($dishwasher);

        IPS\InstanceManager::getInstanceInterface($dishwasher)->RecreateMismatchedVariables();

        $newID = IPS_GetObjectIDByIdent('OptionHalfLoad', $dishwasher);
        $this->assertFalse(IPS_VariableExists($oldID));
        $this->assertSame(VARIABLETYPE_BOOLEAN, IPS_GetVariable($newID)['VariableType']);
        $this->assertNull($this->mismatchPanel($dishwasher));
    }

    public function testArchivedVariableIsKept()
    {
        $archive = IPS_CreateInstance(self::ARCHIVE_GUID);
        $dishwasher = $this->createDishwasher();
        $oldID = $this->replaceWithStringVariable($dishwasher, 'OptionHalfLoad');
        AC_SetLoggingStatus($archive, $oldID, true);
        $this->refreshOptions($dishwasher);

        $this->assertSame('archived - is kept', $this->mismatchRows($dishwasher)[0]['Archive']);

        IPS\InstanceManager::getInstanceInterface($dishwasher)->RecreateMismatchedVariables();

        $this->assertSame($oldID, IPS_GetObjectIDByIdent('OptionHalfLoad', $dishwasher));
        $this->assertCount(1, $this->mismatchRows($dishwasher));
    }

    public function testVariableDeletedByUserDisappearsFromList()
    {
        $dishwasher = $this->createDishwasher();
        $oldID = $this->replaceWithStringVariable($dishwasher, 'OptionHalfLoad');
        $this->refreshOptions($dishwasher);

        IPS_DeleteVariable($oldID);

        $this->assertNull($this->mismatchPanel($dishwasher));
    }

    private function createDishwasher(): int
    {
        $dishwasher = IPS_CreateInstance(self::DEVICE_GUID);
        $parent = IPS_GetInstance($dishwasher)['ConnectionID'];
        IPS\InstanceManager::getInstanceInterface($parent)->selectedProgram = 'Auto2';
        IPS\InstanceManager::setStatus($parent, IS_ACTIVE);

        IPS_SetProperty($dishwasher, 'HaID', self::HAID);
        IPS_SetProperty($dishwasher, 'DeviceType', 'Dishwasher');
        IPS_ApplyChanges($dishwasher);

        return $dishwasher;
    }

    /** What an older build left behind: same ident, but a String variable. */
    private function replaceWithStringVariable(int $instanceID, string $ident): int
    {
        $currentID = IPS_GetObjectIDByIdent($ident, $instanceID);
        $name = IPS_GetName($currentID);
        IPS_DeleteVariable($currentID);

        $variableID = IPS_CreateVariable(VARIABLETYPE_STRING);
        IPS_SetParent($variableID, $instanceID);
        IPS_SetIdent($variableID, $ident);
        IPS_SetName($variableID, $name);
        SetValueString($variableID, 'False');
        return $variableID;
    }

    /** The refresh a SelectedProgram event triggers. */
    private function refreshOptions(int $instanceID): void
    {
        IPS\InstanceManager::getInstanceInterface($instanceID)->RequestAction('RefreshSelectedProgram', '');
    }

    private function formJson(int $instanceID): string
    {
        return IPS\InstanceManager::getInstanceInterface($instanceID)->GetConfigurationForm();
    }

    private function mismatchPanel(int $instanceID): ?array
    {
        foreach (json_decode($this->formJson($instanceID), true)['actions'] as $element) {
            if (($element['type'] ?? '') === 'ExpansionPanel') {
                return $element;
            }
        }
        return null;
    }

    private function mismatchRows(int $instanceID): array
    {
        $panel = $this->mismatchPanel($instanceID);
        $this->assertNotNull($panel, 'The form shows the outdated variables');
        foreach ($panel['items'] as $item) {
            if (($item['name'] ?? '') === 'TypeMismatches') {
                return $item['values'];
            }
        }
        return [];
    }
}
