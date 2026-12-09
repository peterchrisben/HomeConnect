<?php

declare(strict_types=1);
class HomeConnectDevice extends IPSModule
{
    public const RESTRICTIONS = [
        'BSH.Common.Status.RemoteControlStartAllowed',
        'BSH.Common.Status.RemoteControlActive',
        'BSH.Common.Status.LocalControlActive'
    ];

    public const EXCLUDE = [
        'BSH.Common.Root.ActiveProgram'
    ];

    // Options the appliance only reports - forecasts and information about the selected
    // program. programs/available marks some of them with access "read", favorites
    // (programs/selected, programs/active) send no constraints at all, so they are
    // listed here as well. Their variables get no action.
    public const READ_ONLY_OPTIONS = [
        'BSH.Common.Option.BaseProgram',
        'BSH.Common.Option.EnergyForecast',
        'BSH.Common.Option.EstimatedTotalProgramTime',
        'BSH.Common.Option.ProgramName',
        'BSH.Common.Option.RemainingProgramTimeIsEstimated',
        'BSH.Common.Option.WaterForecast',
        'LaundryCare.Common.Option.LoadRecommendation',
        'LaundryCare.Common.Option.ProcessPhase'
    ];

    //Options which are not real options but a kind of 'status updates'
    public const UPDATE_OPTIONS = [
        'BSH.Common.Option.ProgramProgress',
        'BSH.Common.Option.RemainingProgramTime',
        'BSH.Common.Option.ElapsedProgramTime'
    ];

    // Programs that appliances report only via ActiveProgram events and that the
    // API does not list under programs/available (hobs are monitoring-only, oven
    // follow-up/cleaning modes and coffee maker auto-rinsing are started at the
    // appliance). Values are the English display names, translated via locale.json.
    public const EVENT_ONLY_PROGRAM_NAMES = [
        // Hob (monitoring-only appliance)
        'Cooking.Hob.Program.PowerLevelMode'                                                  => 'Power level mode',
        'Cooking.Hob.Program.FryingSensorMode'                                                => 'Frying sensor mode',
        'Cooking.Hob.Program.PowerMoveMode'                                                   => 'PowerMove mode',
        // Hood
        'Cooking.Common.Program.Hood.Interval'                                                => 'Interval venting',
        // Oven follow-up / runtime modes
        'Cooking.Oven.Program.SubsequentMode.ContinueCooking'                                 => 'Continue cooking',
        'Cooking.Oven.Program.SubsequentMode.KeepWarm'                                        => 'Keep warm',
        'Cooking.Oven.Program.SubsequentMode.LeaveToRest'                                     => 'Leave to rest',
        'Cooking.Oven.Program.SubsequentMode.Microwave'                                       => 'Microwave',
        'Cooking.Oven.Program.Dish.SubsequentCooking'                                         => 'Subsequent cooking',
        // Oven cleaning programs (started at the appliance)
        'Cooking.Oven.Program.Cleaning.Pyrolysis'                                             => 'Pyrolytic self-cleaning',
        'Cooking.Oven.Program.Cleaning.Draining'                                              => 'Draining',
        'Cooking.Oven.Program.Cleaning.Drying'                                                => 'Drying',
        'Cooking.Oven.Program.Cleaning.Ecolysis'                                              => 'Ecolysis',
        'Cooking.Oven.Program.CleaningModes.AutoSteamCalibration'                             => 'Auto steam calibration',
        // Coffee maker cleaning modes (auto-rinsing runs on every power cycle)
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.ApplianceOnRinsing'               => 'Rinsing on switch-on',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.ApplianceOffRinsing'              => 'Rinsing on switch-off',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.AutoClean'                        => 'Auto clean',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.AutoDescale'                      => 'Auto descale',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.CalcNClean'                       => "calc'nClean",
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.Clean'                            => 'Clean',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.Descale'                          => 'Descale',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.CleanBrewingUnitManually'         => 'Clean brewing unit manually',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.CleanBrewingUnitManuallyDetailed' => 'Clean brewing unit manually (detailed)',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.CleanOutletManually'              => 'Clean outlet manually',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.FrostProtection'                  => 'Frost protection',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.RemoveWaterFilter'                => 'Remove water filter',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.ReplaceWaterFilter'               => 'Replace water filter',
        'ConsumerProducts.CoffeeMaker.Program.CleaningModes.RinseMilkSystem'                  => 'Rinse milk system'
    ];

    public const EVENT_DESCRIPTIONS = [
        'BSH.Common.Event.ProgramAborted'                                 => 'The program was aborted',
        'BSH.Common.Event.ProgramFinished'                                => 'The program is finished',
        'BSH.Common.Event.AlarmClockElapsed'                              => 'The alarm clock has elapsed',
        'Cooking.Oven.Event.PreheatFinished'                              => 'The preheating phase is finished',
        'Cooking.Oven.Event.RegularPreheatFinished'                       => 'The preheating phase is finished',
        'ConsumerProducts.CoffeeMaker.Event.BeanContainerEmpty'           => 'Please fill bean container',
        'ConsumerProducts.CoffeeMaker.Event.WaterTankEmpty'               => 'Please fill water tank',
        'ConsumerProducts.CoffeeMaker.Event.DripTrayFull'                 => 'Please empty drip tray',
        'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeDescaled'       => 'Please descale device',
        'ConsumerProducts.CoffeeMaker.Event.DeviceDescalingOverdue'       => 'Descaling overdue',
        'ConsumerProducts.CoffeeMaker.Event.DeviceDescalingBlockage'      => 'Device blocked because of descaling overdue',
        'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeCleaned'        => 'Please clean device',
        'ConsumerProducts.CoffeeMaker.Event.DeviceCleaningOverdue'        => 'Cleaning overdue',
        'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeCalcNCleaned'   => 'Please calc n clean device',
        'ConsumerProducts.CoffeeMaker.Event.DeviceCalcNCleanOverdue'      => 'Device calc n clean overdue',
        'ConsumerProducts.CoffeeMaker.Event.DeviceCalcNCleanBlockage'     => 'Device blocked because of calc n clean overdue',
        'Dishcare.Dishwasher.Event.RinseAidNearlyEmpty'                   => 'Please fill RinseAid tank',
        'Dishcare.Dishwasher.Event.SaltNearlyEmpty'                       => 'Please fill salt',
        'LaundryCare.Dryer.Event.DryingProcessFinished'                   => 'Drying Process Finished',
        'LaundryCare.Washer.Event.IDos1FillLevelPoor'                     => 'Please refill i-Dos 1',
        'LaundryCare.Washer.Event.IDos2FillLevelPoor'                     => 'Please refill i-Dos 2',
        'Refrigeration.FridgeFreezer.Event.DoorAlarmFreezer'              => 'Please close door',
        'Refrigeration.FridgeFreezer.Event.DoorAlarmRefrigerator'         => 'Please close door',
        'Refrigeration.FridgeFreezer.Event.TemperatureAlarmFreezer'       => 'The freezer temperature is too high',
        'ConsumerProducts.CleaningRobot.Event.EmptyDustBoxAndCleanFilter' => 'Please empty the dust box and clean the filter',
        'ConsumerProducts.CleaningRobot.Event.RobotIsStuck'               => 'The robot cannot continue  it\'s run',
        'ConsumerProducts.CleaningRobot.Event.DockingStationNotFound'     => 'The robot cannot find the charging station'

    ];

    // Appliance types for which the API provides no program list. Documented at
    // api-docs.home-connect.com ("Programs and Options"): "There are no programs
    // available for ..." (Refrigerator, Freezer, Fridge Freezer, Wine Cooler); for
    // the cook processor "Program support is currently not planned to be released"
    // (only programs/selected and programs/active work). Requesting /programs for
    // these types is a guaranteed SDK.Error.UnsupportedOperation.
    public const PROGRAMLESS_DEVICE_TYPES = [
        'Refrigerator',
        'Freezer',
        'FridgeFreezer',
        'WineCooler',
        'CookProcessor'
    ];
    private const OPTION_DURATION = 'BSH.Common.Option.Duration';
    private const START_IN_RELATIVE = 'BSH.Common.Option.StartInRelative';
    private const START_IN_RELATIVE_DEVICES = ['Microwave', 'Dishwasher', 'Oven'];

    private const ARCHIVE_CONTROL = '{43192F0B-135B-4CE7-A0A7-1475603F3060}';

    private const VARIABLE_TYPE_NAMES = [
        VARIABLETYPE_BOOLEAN => 'Boolean',
        VARIABLETYPE_INTEGER => 'Integer',
        VARIABLETYPE_FLOAT   => 'Float',
        VARIABLETYPE_STRING  => 'String'
    ];

    // Minimum seconds between two full server refreshes (init or value refresh) of a
    // single device. Guards against the request storm caused by bursts of CONNECTED
    // events / parent status flaps, which quickly exhaust the "50 requests per minute"
    // Home Connect limit and, in turn, the daily quota.
    private const REFRESH_MIN_INTERVAL = 30;

    // Actions the module triggers itself via one-shot timers. Their output would end up
    // in the log as "Warning: ... in /var/lib/symcon/scripts/- on line 1", so request
    // errors are only written to the debug there (see $reportErrors).
    private const INTERNAL_ACTIONS = [
        'RefreshSelectedProgram',
        'RefreshDeviceState',
        'RetryRefreshDeviceState',
        'RefreshActiveProgramOptions'
    ];

    // Counts calls to RequestDataFromParent within a single PHP call so a value
    // refresh can report how many server requests it cost (rate-limit diagnostics).
    private $requestCounter = 0;

    // Whether error descriptions of the Home Connect API are echoed to the caller. Only
    // for calls a user started (WebFront, scripts, buttons): background refreshes run in
    // timers and message handlers, where an echo becomes a log warning. A running washer,
    // for example, answers programs/available with "Program currently not available".
    private $reportErrors = false;

    public function Create()
    {
        //Never delete this line!
        parent::Create();

        $this->ConnectParent('{CE76810D-B685-9BE0-CC04-38B204DEAD5E}');

        $parent = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        if (IPS_InstanceExists($parent)) {
            $this->RegisterMessage($parent, IM_CHANGESTATUS);
        }
        $this->RegisterMessage($this->InstanceID, FM_CONNECT);
        $this->RegisterMessage($this->InstanceID, FM_DISCONNECT);

        $this->RegisterPropertyString('HaID', '');
        $this->RegisterPropertyString('DeviceType', '');

        $this->RegisterAttributeString('Settings', '[]');
        $this->RegisterAttributeString('OptionKeys', '[]');
        $this->RegisterAttributeString('InitializationSignature', '');
        $this->RegisterAttributeBoolean('Initialized', false);
        // Unknown event keys already written to the log (once per key, not on every repeat).
        $this->RegisterAttributeString('LoggedUnknownEvents', '[]');
        // Option/setting variables whose type differs from what the API reports now:
        // ident => expected variable type (see checkVariableType).
        $this->RegisterAttributeString('TypeMismatches', '{}');

        // Retries an initialization the refresh throttle had to skip.
        $this->RegisterTimer('RetryRefresh', 0, 'IPS_RequestAction($_IPS[\'TARGET\'], "RetryRefreshDeviceState", "");');

        //Common States
        //States
        if (!IPS_VariableProfileExists('HomeConnect.Common.Status.OperationState')) {
            IPS_CreateVariableProfile('HomeConnect.Common.Status.OperationState', VARIABLETYPE_STRING);
            $this->createAssociations('HomeConnect.Common.Status.OperationState', [
                ['Value' => 'BSH.Common.EnumType.OperationState.Inactive', 'Name' => 'Inactive'],
                ['Value' => 'BSH.Common.EnumType.OperationState.Ready', 'Name' => 'Ready'],
                ['Value' => 'BSH.Common.EnumType.OperationState.DelayedStart', 'Name' => 'Delayed Start'],
                ['Value' => 'BSH.Common.EnumType.OperationState.Run', 'Name' => 'Run'],
                ['Value' => 'BSH.Common.EnumType.OperationState.ActionRequired', 'Name' => 'Action Required'],
                ['Value' => 'BSH.Common.EnumType.OperationState.Finished', 'Name' => 'Finished'],
                ['Value' => 'BSH.Common.EnumType.OperationState.Error', 'Name' => 'Error'],
                ['Value' => 'BSH.Common.EnumType.OperationState.Aborting', 'Name' => 'Aborting'],
            ]);
        }
        if (!IPS_VariableProfileExists('HomeConnect.Common.Status.DoorState')) {
            IPS_CreateVariableProfile('HomeConnect.Common.Status.DoorState', VARIABLETYPE_STRING);
            $this->createAssociations('HomeConnect.Common.Status.DoorState', [
                ['Value' => 'BSH.Common.EnumType.DoorState.Open', 'Name' => 'Open'],
                ['Value' => 'BSH.Common.EnumType.DoorState.Closed', 'Name' => 'Closed'],
                ['Value' => 'BSH.Common.EnumType.DoorState.Locked', 'Name' => 'Locked'],
            ]);
        }

        //Update Options
        if (!IPS_VariableProfileExists('HomeConnect.Common.Option.ProgramProgress')) {
            IPS_CreateVariableProfile('HomeConnect.Common.Option.ProgramProgress', VARIABLETYPE_INTEGER);
            IPS_SetVariableProfileText('HomeConnect.Common.Option.ProgramProgress', '', ' ' . '%');
        }

        if (!IPS_VariableProfileExists('HomeConnect.Common.Option.RemainingProgramTime')) {
            IPS_CreateVariableProfile('HomeConnect.Common.Option.RemainingProgramTime', VARIABLETYPE_INTEGER);
            IPS_SetVariableProfileText('HomeConnect.Common.Option.RemainingProgramTime', '', ' ' . $this->Translate('Seconds'));
        }

        if (!IPS_VariableProfileExists('HomeConnect.Common.Option.ElapsedProgramTime')) {
            IPS_CreateVariableProfile('HomeConnect.Common.Option.ElapsedProgramTime', VARIABLETYPE_INTEGER);
            IPS_SetVariableProfileText('HomeConnect.Common.Option.ElapsedProgramTime', '', ' ' . $this->Translate('Seconds'));
        }

        //Restriction
        if (!IPS_VariableProfileExists('HomeConnect.YesNo')) {
            IPS_CreateVariableProfile('HomeConnect.YesNo', VARIABLETYPE_BOOLEAN);
            IPS_SetVariableProfileAssociation('HomeConnect.YesNo', true, $this->Translate('Yes'), '', -1);
            IPS_SetVariableProfileAssociation('HomeConnect.YesNo', false, $this->Translate('No'), '', -1);
        }
    }

    public function Destroy()
    {
        //Never delete this line!
        parent::Destroy();
    }

    public function ApplyChanges()
    {
        //Never delete this line!
        parent::ApplyChanges();

        $this->removeMisplacedStatusOptions();

        if (IPS_GetKernelRunlevel() === KR_READY) {
            $this->refreshDeviceState($this->needsInitialization(), 'ApplyChanges');
        }

        $this->SetReceiveDataFilter('.*' . $this->ReadPropertyString('HaID') . '.*');
    }

    public function MessageSink($Timestamp, $SenderID, $MessageID, $Data)
    {
        //Never delete this line!
        parent::MessageSink($Timestamp, $SenderID, $MessageID, $Data);

        $parentID = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        if ($SenderID == $parentID && $MessageID == IM_CHANGESTATUS) {
            // Only react to a real parent status transition. During rate-limit
            // flapping IM_CHANGESTATUS fires many times per second with the same
            // status; without this guard each one would trigger a refresh.
            $newStatus = (int) $Data[0];
            if ((int) $this->GetBuffer('LastParentStatus') === $newStatus) {
                return;
            }
            $this->SetBuffer('LastParentStatus', (string) $newStatus);
            $this->refreshDeviceState($newStatus == IS_ACTIVE && $this->needsInitialization(), sprintf('IM_CHANGESTATUS(%s)', $newStatus));
            return;
        }

        if ($SenderID == $this->InstanceID) {
            switch ($MessageID) {
                case FM_CONNECT:
                    $this->RegisterMessage($Data[0], IM_CHANGESTATUS);
                    $this->refreshDeviceState($this->needsInitialization(), 'FM_CONNECT');
                    return;

                case FM_DISCONNECT:
                    $this->setInstanceStatus(IS_INACTIVE);
                    return;
            }
        }
    }

    public function ReceiveData($String)
    {
        $this->SendDebug('ReceiveData', $String, 0);
        $data = json_decode($String, true);
        switch ($data['Event']) {
            case 'DISCONNECTED':
                $this->setConnected(false);
                if (@IPS_GetObjectIDByIdent('OperationState', $this->InstanceID)) {
                    // Offline device set OperationState to Inactive
                    $this->SetValue('OperationState', 'BSH.Common.EnumType.OperationState.Inactive');
                }
                break;
            case 'CONNECTED':
                $this->setConnected(true);
                // Device comes online -> refresh states. Decouple from the event thread:
                // refreshDeviceState performs synchronous cloud calls, and doing them
                // inline blocks ReceiveData while the parent is busy (e.g. reconnecting the
                // stream) -> "Warten auf Skriptresultat fehlgeschlagen" / thread pile-up.
                $this->RegisterOnceTimer('RefreshDeviceState', 'IPS_RequestAction($_IPS[\'TARGET\'], "RefreshDeviceState", "");');
                break;
            case 'STATUS':
            case 'NOTIFY':
                $items = json_decode($data['Data'], true)['items'];
                // $this->SendDebug($cleanData['event'], json_encode($items), 0);
                foreach ($items as $item) {
                    if ($item['key'] == 'BSH.Common.Root.ActiveProgram') {
                        $this->updateActiveProgram($item['value'] ?? null);
                        continue;
                    }
                    if (in_array($item['key'], self::EXCLUDE)) {
                        continue;
                    }
                    $ident = $this->getLastSnippet($item['key']);
                    if (in_array($item['key'], self::RESTRICTIONS)) {
                        $this->createVariableByData($item);
                        $this->SendDebug('Restriction', json_encode($item), 0);
                        continue;
                    }

                    preg_match('/.+\.(?P<type>.+)\..+/m', $item['key'], $matches);
                    if ($matches) {
                        switch ($matches['type']) {
                            case 'Status':
                                $readyAgain = $this->isReturnToReady($item);
                                $this->createStates(['data' => ['status' => [$item]]]);
                                if ($readyAgain) {
                                    // The running program may have reduced the offered options
                                    // (programs/available depends on the operation state).
                                    // Same deferred refresh as for a SelectedProgram event.
                                    $this->RegisterOnceTimer('RefreshSelectedProgram', 'IPS_RequestAction($_IPS[\'TARGET\'], "RefreshSelectedProgram", "");');
                                }
                                break;

                            default:
                                if (in_array($item['key'], self::UPDATE_OPTIONS)) {
                                    $this->createVariableByData($item);
                                    break;
                                }
                                if ($ident == 'SelectedProgram') {
                                    // Decouple the cloud lookup from the event thread: doing
                                    // it inline blocks ReceiveData on the flow-handler thread
                                    // while the parent is still delivering the event (re-entrant
                                    // deadlock -> "Warten auf Skriptresultat fehlgeschlagen").
                                    // A one-shot timer runs the refresh via RequestAction on its
                                    // own thread; a burst of events just re-arms it (coalesces).
                                    $this->RegisterOnceTimer('RefreshSelectedProgram', 'IPS_RequestAction($_IPS[\'TARGET\'], "RefreshSelectedProgram", "");');
                                }
                                if (strpos($item['key'], 'Option') != false) {
                                    $ident = 'Option' . $ident;
                                }
                                if (@IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
                                    if (strpos($ident, 'Option') === 0) {
                                        $this->ensureOptionAssociation($ident, $item['value'], $item['displayvalue'] ?? '');
                                    } elseif ($ident == 'SelectedProgram' && is_string($item['value']) && $item['value'] != '') {
                                        // Programs chosen at the appliance are reported here
                                        // although programs does not list them.
                                        $this->ensureProgramAssociation($item['value']);
                                    }
                                    $this->SetValue($ident, $item['value']);
                                } elseif (strpos($ident, 'Option') === 0) {
                                    // The variable may be created only moments later by
                                    // refreshActiveProgramOptions - keep the value so it
                                    // does not start out empty (see rememberPendingOptionValue).
                                    $this->rememberPendingOptionValue($ident, $item['value']);
                                }
                                $this->SendDebug($ident, strval($item['value']), 0);
                                break;
                        }
                    }
                }
                break;

            case 'EVENT':
                $eventData = json_decode($data['Data'], true);
                foreach ($eventData['items'] as $item) {
                    if ($item['value'] == 'BSH.Common.EnumType.EventPresentState.Present') {
                        $this->ensureEventAssociation($item['key']);
                        $this->SetValue('Event', $item['key']);
                        $level = $this->Translate($item['level']);
                        $event = GetValueFormattedEx($this->GetIDForIdent('Event'), $item['key']);
                        if (isset(self::EVENT_DESCRIPTIONS[$item['key']])) {
                            $detailedEvent = $this->Translate(self::EVENT_DESCRIPTIONS[$item['key']]);
                        } else {
                            $this->logUnknownEventOnce($item['key'], $data['Data']);
                            $detailedEvent = '';
                        }
                        $eventDescription = sprintf('%s: %s - %s', $level, $event, $detailedEvent);
                        $this->SetValue('EventDescription', $eventDescription);
                    } else {
                        $this->SetValue('Event', '');
                        $this->SetValue('EventDescription', '');
                    }
                }
                break;

        }
    }

    public function GetConfigurationForm()
    {
        $form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);
        $form['actions'] = array_merge($this->getTypeMismatchFormElements(), $form['actions']);
        return json_encode($form);
    }

    public function RequestAction($Ident, $Value)
    {
        $previousReportErrors = $this->reportErrors;
        $this->reportErrors = !in_array($Ident, self::INTERNAL_ACTIONS, true);
        try {
            $this->handleAction($Ident, $Value);
        } finally {
            $this->reportErrors = $previousReportErrors;
        }
    }

    public function InitializeDevice()
    {
        // Button in the configuration form: show errors to the user.
        $this->runReportingErrors(function ()
        {
            $this->initializeDeviceState();
        });
    }

    /**
     * Button in the configuration form, only shown if variables with an outdated type
     * exist. Deletes them so they are created again with the type the API reports.
     * Archived variables are kept: deleting them would drop their logged data.
     */
    public function RecreateMismatchedVariables()
    {
        $mismatches = $this->readTypeMismatches();
        $recreated = 0;
        $kept = 0;
        foreach (array_keys($mismatches) as $ident) {
            $variableID = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
            if (!$variableID || !IPS_VariableExists($variableID)) {
                unset($mismatches[$ident]);
                continue;
            }
            if ($this->isArchived($variableID)) {
                $kept++;
                continue;
            }
            $this->SendDebug(__FUNCTION__, sprintf('Deleting %s (#%d) to recreate it with the current type', $ident, $variableID), 0);
            IPS_DeleteVariable($variableID);
            unset($mismatches[$ident]);
            $recreated++;
        }
        $this->writeTypeMismatches($mismatches);

        if ($recreated > 0) {
            // Same as the "Initialize Device" button: creates the settings and the options
            // of the selected program again. Options of other programs follow as soon as
            // such a program is selected.
            $this->runReportingErrors(function ()
            {
                $this->initializeDeviceState();
            });
        }
        $rows = $this->getTypeMismatchRows();
        $this->UpdateFormField('TypeMismatches', 'values', json_encode($rows));
        $this->UpdateFormField('TypeMismatches', 'visible', count($rows) > 0);
        $this->UpdateFormField('RecreateMismatchedVariables', 'visible', count($rows) > 0);
        $this->UpdateFormField('TypeMismatchResult', 'caption', sprintf($this->Translate('%d variables recreated, %d archived variables kept.'), $recreated, $kept));
        $this->UpdateFormField('TypeMismatchResult', 'visible', true);
    }

    public function RequestDataFromParent(string $endpoint, string $payload = '')
    {
        // Public entry point for scripts: errors are reported to the caller as before.
        return $this->runReportingErrors(function () use ($endpoint, $payload)
        {
            return $this->requestFromParent($endpoint, $payload);
        });
    }

    // Time source for the module timers of the test stubs (as in WebOAuthModule).
    protected function getTime(): int
    {
        return time();
    }

    private function runReportingErrors(callable $call)
    {
        $previousReportErrors = $this->reportErrors;
        $this->reportErrors = true;
        try {
            return $call();
        } finally {
            $this->reportErrors = $previousReportErrors;
        }
    }

    private function handleAction($Ident, $Value)
    {
        $applyValue = false;
        switch ($Ident) {
            case 'RefreshSelectedProgram':
                // Internal action, triggered by the one-shot timer armed in ReceiveData.
                // Runs the deferred selected-program/option refresh off the event thread.
                $this->updateOptionValues($this->getSelectedProgram());
                return;

            case 'RefreshDeviceState':
                // Internal action, triggered by the one-shot timer armed on a CONNECTED
                // event. Runs the (cloud-heavy) state refresh off the event thread.
                $this->refreshDeviceState($this->needsInitialization(), 'Event:CONNECTED (deferred)');
                return;

            case 'RetryRefreshDeviceState':
                // Internal action, triggered by the RetryRefresh timer: repeats an
                // initialization the refresh throttle had to skip.
                $this->refreshDeviceState($this->needsInitialization(), 'RetryRefresh');
                return;

            case 'RefreshActiveProgramOptions':
                // Internal action, triggered by the one-shot timer armed in
                // updateActiveProgram(). Creates the option variables for a program
                // that is only reported via ActiveProgram.
                $this->refreshActiveProgramOptions();
                return;

            case 'UseDuration':
                $applyValue = true;
                break;

            case 'SelectedProgram':
                if (!$this->switchable()) {
                    //TODO: better error message
                    echo $this->Translate('RemoteControl not active / RemoteStart not active / LocalControl active');
                    return;
                }
                if ($this->GetValue('OperationState') == 'BSH.Common.EnumType.OperationState.Run') {
                    echo $this->Translate('Device is running');
                    return;
                }
                if (!in_array($this->ReadPropertyString('DeviceType'), ['Oven', 'Hood'])) {
                    $payload = [
                        'data' => [
                            'key'     => $Value,
                            'options' => []
                        ]
                    ];
                    $response = $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/selected', json_encode($payload));
                    if (!$this->responseHasError($response)) {
                        $this->updateOptionValues($this->getSelectedProgram());
                    }
                } else {
                    $program = $this->getProgram($Value);
                    if ($program !== false) {
                        $this->updateOptionValues($program);
                    }
                }
                break;

            case 'Control':
                switch ($Value) {
                    case 'Start':
                        if (!$this->switchable()) {
                            echo $this->Translate('RemoteControl not active / RemoteStart not active / LocalControl active');
                            return;
                        }
                        $payload = [
                            'data' => [
                                'key'     => $this->GetValue('SelectedProgram'),
                                'options' => $this->sendOptionsOnProgramStart() ? $this->createOptionPayload() : []
                            ]
                        ];
                        $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/active', json_encode($payload));
                        break;

                    case 'Stop':
                        if (!$this->switchable()) {
                            echo $this->Translate('RemoteControl not active / RemoteStart not active / LocalControl active');
                            return;
                        }
                        $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/active', 'DELETE');
                        break;

                    case 'Pause':
                        if (!$this->executeApplicanceCommand('BSH.Common.Command.PauseProgram')) {
                            return;
                        }
                        break;

                    case 'Resume':
                        if (!$this->executeApplicanceCommand('BSH.Common.Command.ResumeProgram')) {
                            return;
                        }
                        break;
                }
                break;

            default:
                if (!$this->switchable()) {
                    echo $this->Translate('RemoteControl not active / RemoteStart not active / LocalControl active');
                    return;
                }
                $availableOptions = $this->getValidOptions();
                if (isset($availableOptions[$Ident])) {
                    $optionKeys = json_decode($this->ReadAttributeString('OptionKeys'), true);
                    if (!isset($optionKeys[$Ident])) {
                        break;
                    }
                    $optionKey = $optionKeys[$Ident];
                    if (in_array($optionKey, self::READ_ONLY_OPTIONS, true)) {
                        echo $this->Translate('This value is reported by the appliance and cannot be changed');
                        return;
                    }
                    if ($optionKey == self::OPTION_DURATION && @IPS_GetObjectIDByIdent('UseDuration', $this->InstanceID) && !$this->GetValue('UseDuration')) {
                        $applyValue = true;
                        break;
                    }
                    if (!in_array($this->ReadPropertyString('DeviceType'), ['Oven', 'Hood'])) {
                        if ($optionKey == self::START_IN_RELATIVE && $this->useStartInRelativeStartCommand()) {
                            if (@IPS_GetObjectIDByIdent('OperationState', $this->InstanceID) && ($this->GetValue('OperationState') == 'BSH.Common.EnumType.OperationState.DelayedStart')) {
                                $payload = ['data' => $this->createOptionRequestData($Ident, $optionKey, $Value)];
                                $endpoint = 'homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/active/options/' . $optionKey;
                                $response = $this->requestFromParent($endpoint, json_encode($payload));
                                $applyValue = !$this->responseHasError($response);
                            } else {
                                $this->SendDebug(__FUNCTION__, self::START_IN_RELATIVE . ' is sent with programs/active on start command', 0);
                                $applyValue = true;
                            }
                        } else {
                            $payload = ['data' => $this->createOptionRequestData($Ident, $optionKey, $Value)];
                            $response = $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/selected/options/' . $optionKey, json_encode($payload));
                            $applyValue = !$this->responseHasError($response);
                        }
                    } else {
                        $applyValue = true;
                    }
                } elseif (strpos($Ident, 'Option') === 0 && @IPS_GetObjectIDByIdent($Ident, $this->InstanceID)) {
                    // A hidden option is not offered by the current program. Dropping the
                    // value silently made a start script believe the start time was set.
                    echo $this->Translate('This option is not available for the current program');
                    return;
                }

                $availableSettings = json_decode($this->ReadAttributeString('Settings'), true);
                $this->SendDebug('Settings', json_encode($availableSettings), 0);
                if (isset($availableSettings[$Ident])) {
                    $payload = [
                        'data' => [
                            'key'   => $availableSettings[$Ident]['key'],
                            'value' => $Value
                        ]
                    ];
                    $response = $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/settings/' . $availableSettings[$Ident]['key'], json_encode($payload));
                    $applyValue = !$this->responseHasError($response);
                }
                break;
        }
        if ($Ident != 'Control' && $applyValue) {
            $this->SetValue($Ident, $Value);
        }
    }

    private function initializeDeviceState()
    {
        $this->WriteAttributeBoolean('Initialized', false);
        if ($this->createStates()) {
            $this->setupSettings();
            if ($this->createPrograms()) {
                $this->ensureControlVariable(2);
                if (@IPS_GetObjectIDByIdent('OperationState', $this->InstanceID) && ($this->GetValue('OperationState') == 'BSH.Common.EnumType.OperationState.Ready')) {
                    $this->updateOptionValues($this->getSelectedProgram());
                } else {
                    // While a program runs, programs/selected gives no option list. Read the
                    // running program instead, so "Initialize Device" also takes effect
                    // during a run (e.g. after a module update).
                    $this->refreshActiveProgramOptions();
                }
            }
            $this->createEventProfile();
            $this->MaintainVariable('Event', $this->Translate('Event'), VARIABLETYPE_STRING, 'HomeConnect.Event.' . $this->ReadPropertyString('DeviceType'), 0, true);
            $this->MaintainVariable('EventDescription', $this->Translate('Event Description'), VARIABLETYPE_STRING, '', 0, true);
            $this->WriteAttributeString('InitializationSignature', $this->getInitializationSignature());
            $this->WriteAttributeBoolean('Initialized', true);
        }
    }

    private function requestFromParent(string $endpoint, string $payload = '')
    {
        $this->requestCounter++;
        $this->SendDebug(__FUNCTION__, sprintf('endpoint: %s, payload: %s', $endpoint, $payload), 0);
        $data = [
            'DataID'      => '{41DDAA3B-65F0-B833-36EE-CEB57A80D022}',
            'Endpoint'    => $endpoint
        ];
        if ($payload) {
            $data['Payload'] = $payload;
        }
        $response = $this->SendDataToParent(json_encode($data));
        if (!is_string($response)) {
            $this->SendDebug('ErrorResponseRaw', var_export($response, true), 0);
            $response = $this->buildParentResponseError('Client.Error.ParentResponse', $this->Translate('No response from parent instance'));
        }

        if ($response === '') {
            $this->SendDebug('responseData', $response, 0);
            return $response;
        }

        $errorDetector = json_decode($response, true);
        if (!is_array($errorDetector)) {
            $this->SendDebug('ErrorResponseRaw', $response, 0);
            $response = $this->buildParentResponseError('Client.Error.ParentResponse', $this->Translate('Invalid JSON response from parent instance'));
            $errorDetector = json_decode($response, true);
        }

        if (isset($errorDetector['error'])) {
            // Log error responses so failures are visible in debug output.
            $this->SendDebug('ErrorResponse', $response, 0);
            switch ($errorDetector['error']['key']) {
                case 'SDK.Error.UnsupportedProgram':
                case 'SDK.Error.UnsupportedOperation':
                case 'SDK.Error.NoProgramSelected':
                case 'SDK.Error.HomeAppliance.Connection.Initialization.Failed':
                case '429':
                    return $response;

                default:
                    $this->SendDebug('ErrorPayload', $payload, 0);
                    $this->SendDebug('ErrorEndpoint', $endpoint, 0);
                    if ($this->reportErrors && isset($errorDetector['error']['description'])) {
                        echo $errorDetector['error']['description']; //Not translated  due to the dynamic content
                    }
                    break;
            }
        }
        $this->SendDebug('responseData', $response, 0);
        return $response;
    }

    private function refreshDeviceState(bool $initializeDevice, string $trigger = ''): void
    {
        // DEBUG (rate-limit analysis): record every refresh, its trigger and the chosen path.
        $this->SendDebug(__FUNCTION__, sprintf('trigger: %s, mode: %s, activeParent: %s', $trigger, $initializeDevice ? 'init' : 'valueRefresh', $this->HasActiveParent() ? 'yes' : 'no'), 0);
        if ($this->HasActiveParent() && $this->ReadPropertyString('HaID')) {
            $this->SetSummary($this->ReadPropertyString('HaID'));
            $wait = $this->refreshThrottled();
            if ($wait > 0) {
                // Too soon since the last refresh - skip the server round-trips but
                // keep the instance active. Live STATUS/NOTIFY events still update
                // values directly (they do not go through this path). A skipped
                // initialization has no such substitute: retry it after the window.
                // A throttled value refresh leaves a pending retry alone.
                $this->SendDebug(__FUNCTION__, sprintf('throttled (trigger: %s)', $trigger), 0);
                if ($initializeDevice || $this->needsInitialization()) {
                    $this->SetTimerInterval('RetryRefresh', $wait * 1000);
                }
                $this->setInstanceStatus(IS_ACTIVE);
                return;
            }
            // This refresh runs now and supersedes a pending retry - unless it is a value
            // refresh and the initialization is still due.
            if ($initializeDevice || !$this->needsInitialization()) {
                $this->SetTimerInterval('RetryRefresh', 0);
            }
            if ($initializeDevice) {
                $this->initializeDeviceState();
            } else {
                // Structure is already in place; pull fresh values so a restart or
                // reconnect does not keep showing stale status (e.g. OperationState).
                $this->refreshDeviceValues();
            }
            $this->setInstanceStatus(IS_ACTIVE);
            return;
        }

        // No parent to refresh from: stop a pending retry, it would fire every 1-30 s for
        // nothing. The parent's status change back to IS_ACTIVE starts the initialization
        // again. That only holds while the parent itself is inactive: HasActiveParent()
        // also fails while just the event-stream IO above it is down (stream dropped,
        // reconnecting). The cloud stays IS_ACTIVE then, no status change follows, and the
        // retry is the only thing left to run the initialization once the IO is back.
        if ($this->ReadPropertyString('HaID') == '' || !$this->parentIsActive()) {
            $this->SetTimerInterval('RetryRefresh', 0);
        }
        $this->setInstanceStatus(IS_INACTIVE);
    }

    /**
     * Status of the parent instance itself. HasActiveParent() checks the whole chain up
     * to the IO, but only a status change of the parent itself reaches MessageSink.
     */
    private function parentIsActive(): bool
    {
        $parentID = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        return IPS_InstanceExists($parentID) && IPS_GetInstance($parentID)['InstanceStatus'] == IS_ACTIVE;
    }

    /**
     * Rate-limit guard shared by the init and the value-refresh path: allows at most
     * one full server refresh per REFRESH_MIN_INTERVAL seconds. The timestamp lives in
     * a runtime buffer, so it resets on restart (a restart should refresh immediately).
     * Returns the seconds to wait, 0 if the refresh may run (and records it).
     */
    private function refreshThrottled(): int
    {
        $now = time();
        $last = (int) $this->GetBuffer('LastRefresh');
        if ($last !== 0 && ($now - $last) < self::REFRESH_MIN_INTERVAL) {
            // Seconds until the next refresh is allowed.
            return self::REFRESH_MIN_INTERVAL - ($now - $last);
        }
        $this->SetBuffer('LastRefresh', (string) $now);
        return 0;
    }

    /**
     * Lightweight value refresh for an already initialized device. Only updates the
     * values of existing variables (status, settings, selected program) without
     * recreating variables/profiles/programs. This keeps the structure-init
     * optimization (needsInitialization) intact while fixing stale values after a
     * restart or event-stream reconnect.
     */
    private function refreshDeviceValues(): void
    {
        // Nothing to refresh before the structure exists - the init path handles that.
        if (!$this->ReadAttributeBoolean('Initialized')) {
            $this->SendDebug(__FUNCTION__, 'skipped (not initialized)', 0);
            return;
        }

        // Count the server requests this refresh causes (rate-limit diagnostics).
        $requestsBefore = $this->requestCounter;

        // Current status values (OperationState, DoorState, restrictions, ...).
        // Skips silently on an offline device (createStates returns false on error).
        $this->createStates();

        // Current setting values (PowerState, temperatures, ...) - values only,
        // no per-setting constraint fetch and no profile rebuild.
        $settings = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/settings'), true);
        if (isset($settings['data']['settings'])) {
            foreach ($settings['data']['settings'] as $setting) {
                $ident = $this->getLastSnippet($setting['key']);
                if (array_key_exists('value', $setting) && @IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
                    $this->SetValue($ident, $setting['value']);
                }
            }
        }

        // Current selected program and its option values (only meaningful when ready).
        if (@IPS_GetObjectIDByIdent('OperationState', $this->InstanceID)
            && ($this->GetValue('OperationState') == 'BSH.Common.EnumType.OperationState.Ready')) {
            $this->updateOptionValues($this->getSelectedProgram());
        }

        $this->SendDebug(__FUNCTION__, sprintf('done (%d requests)', $this->requestCounter - $requestsBefore), 0);
    }

    private function setInstanceStatus(int $status): void
    {
        // Only update the status when it actually changes, so monitoring
        // (e.g. EventControl scripts) is not triggered on every refresh.
        if ($this->GetStatus() !== $status) {
            $this->SetStatus($status);
        }
    }

    /**
     * "Connected" mirrors the connection state Home Connect reports for the appliance.
     * OperationState Inactive cannot tell this apart: a switched-off but connected
     * appliance reports Inactive as well.
     */
    private function setConnected(bool $connected): void
    {
        $this->MaintainVariable('Connected', $this->Translate('Connected'), VARIABLETYPE_BOOLEAN, 'HomeConnect.YesNo', 0, true);
        $this->SetValue('Connected', $connected);
    }

    private function needsInitialization(): bool
    {
        if ($this->ReadPropertyString('HaID') == '') {
            return false;
        }

        if (!$this->ReadAttributeBoolean('Initialized')) {
            return true;
        }

        return $this->ReadAttributeString('InitializationSignature') !== $this->getInitializationSignature();
    }

    private function getInitializationSignature(): string
    {
        return json_encode([
            'HaID'       => $this->ReadPropertyString('HaID'),
            'DeviceType' => $this->ReadPropertyString('DeviceType')
        ]);
    }

    private function createPrograms()
    {
        if (in_array($this->ReadPropertyString('DeviceType'), self::PROGRAMLESS_DEVICE_TYPES, true)) {
            $this->SendDebug(__FUNCTION__, 'Skipped: the API provides no programs for this appliance type', 0);
            return;
        }
        $rawPrograms = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs'), true);
        if (isset($rawPrograms['error'])) {
            return;
        }
        $programs = $rawPrograms['data']['programs'];
        $this->SendDebug(__FUNCTION__, json_encode($programs), 0);
        $profileName = 'HomeConnect.' . $this->ReadPropertyString('DeviceType') . '.Programs';
        if (!IPS_VariableProfileExists($profileName)) {
            IPS_CreateVariableProfile($profileName, VARIABLETYPE_STRING);
        } else {
            //Clear profile if it exists
            foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
                IPS_SetVariableProfileAssociation($profileName, $association['Value'], '', '', 0);
            }
        }
        foreach ($programs as $program) {
            preg_match('/(?P<program>.+)\.(?P<value>.+)/m', $program['key'], $matches);
            $displayName = isset($program['name']) ? $program['name'] : $matches['value'];
            IPS_SetVariableProfileAssociation($profileName, $program['key'], $displayName, '', -1);
        }
        $ident = 'SelectedProgram';
        $this->MaintainVariable($ident, $this->Translate('Program'), VARIABLETYPE_STRING, $profileName, 1, true);
        $this->EnableAction($ident);
        // The rebuild keeps only the listed programs. A program chosen at the appliance
        // and still selected would show its raw key until the next event.
        $selectedProgram = $this->GetValue($ident);
        if (is_string($selectedProgram) && $selectedProgram != '') {
            $this->ensureProgramAssociation($selectedProgram);
        }
        return true;
    }

    private function createOptionPayload()
    {
        $availableOptions = $this->getValidOptions();
        $optionKeys = json_decode($this->ReadAttributeString('OptionKeys'), true);
        $this->SendDebug('OptionKeys', json_encode($optionKeys), 0);
        $optionsPayload = [];
        $useDuration = !@IPS_GetObjectIDByIdent('UseDuration', $this->InstanceID) || $this->GetValue('UseDuration');
        // Re-check the selected program definition so the start payload only contains options accepted by programs/active.
        $startableOptionKeys = $this->getStartableOptionKeys();
        foreach ($availableOptions as $ident => $key) {
            if (!isset($optionKeys[$ident])) {
                continue;
            }
            $optionKey = $optionKeys[$ident];
            if ($optionKey == self::OPTION_DURATION && !$useDuration) {
                continue;
            }
            if ($startableOptionKeys !== [] && !isset($startableOptionKeys[$optionKey])) {
                $this->SendDebug(__FUNCTION__, sprintf('Skipping unsupported start option: %s', $optionKey), 0);
                continue;
            }
            $optionsPayload[] = $this->createOptionRequestData($ident, $optionKey, $this->GetValue($ident));
        }
        return $optionsPayload;
    }

    private function getStartableOptionKeys()
    {
        $selectedProgram = $this->GetValue('SelectedProgram');
        if ($selectedProgram == '') {
            return [];
        }

        $program = $this->getProgram($selectedProgram);
        if (!is_array($program) || !isset($program['options']) || !is_array($program['options'])) {
            return [];
        }

        $startableOptionKeys = [];
        foreach ($program['options'] as $option) {
            if (!isset($option['key'])) {
                continue;
            }

            $constraints = isset($option['constraints']) && is_array($option['constraints']) ? $option['constraints'] : [];
            $access = isset($constraints['access']) ? strtolower((string) $constraints['access']) : '';
            if ($access !== '' && strpos($access, 'write') === false) {
                continue;
            }

            $startableOptionKeys[$option['key']] = true;
        }

        return $startableOptionKeys;
    }

    private function createOptionRequestData($ident, $key, $value)
    {
        $data = [
            'key'   => $key,
            'value' => $value
        ];
        $profileName = IPS_GetVariable($this->GetIDForIdent($ident))['VariableProfile'];
        if ($profileName) {
            $profile = IPS_GetVariableProfile($profileName);
            $suffix = str_replace(' ', '', $profile['Suffix']);
            if ($suffix) {
                $data['unit'] = $suffix;
            }
        }
        return $data;
    }

    /**
     * True for an OperationState status item that brings the appliance back to Ready
     * from another state. Ovens and hoods keep their program selection locally, and a
     * device without a selected program has nothing to refresh.
     */
    private function isReturnToReady(array $item)
    {
        if ($item['key'] != 'BSH.Common.Status.OperationState' || $item['value'] != 'BSH.Common.EnumType.OperationState.Ready') {
            return false;
        }
        if (in_array($this->ReadPropertyString('DeviceType'), ['Oven', 'Hood'])) {
            return false;
        }
        if (!@IPS_GetObjectIDByIdent('OperationState', $this->InstanceID) || !@IPS_GetObjectIDByIdent('SelectedProgram', $this->InstanceID)) {
            return false;
        }
        return $this->GetValue('OperationState') != 'BSH.Common.EnumType.OperationState.Ready' && $this->GetValue('SelectedProgram') != '';
    }

    private function useStartInRelativeStartCommand()
    {
        return in_array($this->ReadPropertyString('DeviceType'), self::START_IN_RELATIVE_DEVICES);
    }

    private function sendOptionsOnProgramStart()
    {
        return in_array($this->ReadPropertyString('DeviceType'), ['Oven', 'Hood', 'Dishwasher', 'Microwave']);
    }

    /**
     * @param string|array $program Der Programmschlüssel oder das bereits abgerufene Programmdaten-Array.
     * @param bool $clearSelectionOnFailure Bei fehlenden Programmdaten die Programmauswahl
     *                                      zurücksetzen (Standard, Selected-Program-Pfad) oder
     *                                      unverändert lassen (Active-Program-Pfad).
     * @param bool $hideMissing Optionen, die das Programm nicht nennt, verstecken (Standard,
     *                          Selected-Program-Pfad) oder nur fehlende einblenden
     *                          (Active-Program-Pfad).
     * @return bool false, wenn keine Programmdaten zu bekommen waren
     */
    private function updateOptionVariables($program, $clearSelectionOnFailure = true, $hideMissing = true)
    {
        $rawOptions = $this->resolveProgramData($program);

        $this->SendDebug('RawOptions', json_encode($rawOptions), 0);
        if (!$rawOptions) {
            if ($clearSelectionOnFailure) {
                $this->SetValue('SelectedProgram', '');
                $this->setOptionsDisabled(true);
                $this->syncUseDurationVariable(false, 0);
            }
            return false;
        }
        $this->setOptionsDisabled(false);
        $options = isset($rawOptions['options']) && is_array($rawOptions['options']) ? $rawOptions['options'] : [];
        $position = 10;
        $availableOptions = [];
        $deviceType = $this->ReadPropertyString('DeviceType');
        foreach ($options as $option) {
            // Progress and remaining time have status variables of their own (see UPDATE_OPTIONS).
            if (in_array($option['key'], self::EXCLUDE) || in_array($option['key'], self::UPDATE_OPTIONS)) {
                continue;
            }
            $key = $option['key'];
            preg_match('/.+\.(?P<option>.+)/m', $key, $matches);
            $ident = $matches['option'];
            $availableOptions[] = "Option$ident";
            $profileName = "HomeConnect.$deviceType.Option.$ident";
            $this->createVariableFromConstraints($profileName, $option, 'Option', $position);
            $position++;
        }

        $children = IPS_GetChildrenIDs($this->InstanceID);
        $optionVariables = [];
        foreach ($children as $child) {
            $object = IPS_GetObject($child);
            if (strpos($object['ObjectIdent'], 'Option') !== false) {
                $optionVariables[$object['ObjectIdent']] = $child;
            }
        }
        foreach ($optionVariables as $ident => $variableID) {
            $available = in_array($ident, $availableOptions);
            if ($available || $hideMissing) {
                IPS_SetHidden($variableID, !$available);
            }
        }

        // The duration switch follows its option: without $hideMissing it is shown (or
        // created), but an existing one is never hidden.
        $durationAvailable = in_array('OptionDuration', $availableOptions);
        if ($durationAvailable || $hideMissing || !@IPS_GetObjectIDByIdent('UseDuration', $this->InstanceID)) {
            $this->syncUseDurationVariable($durationAvailable, $position);
        }
        $position++;
        $this->ensureControlVariable($position);
        return true;
    }

    private function syncUseDurationVariable($visible, $position)
    {
        $ident = 'UseDuration';
        $exists = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
        $this->MaintainVariable($ident, $this->Translate('Use duration option'), VARIABLETYPE_BOOLEAN, 'HomeConnect.YesNo', $position, true);
        $this->EnableAction($ident);
        if (!$exists) {
            $this->SetValue($ident, false);
        }
        $variableID = $this->GetIDForIdent($ident);
        IPS_SetHidden($variableID, !$visible);
        IPS_SetDisabled($variableID, !$visible);
    }

    private function ensureControlVariable($position)
    {
        $deviceType = $this->ReadPropertyString('DeviceType');
        if (!$deviceType) {
            return;
        }
        $profileName = "HomeConnect.Control.$deviceType";
        if (!IPS_VariableProfileExists($profileName)) {
            IPS_CreateVariableProfile($profileName, VARIABLETYPE_STRING);
            $associations = [
                ['Value' => 'Start', 'Name' => $this->Translate('Start')],
                ['Value' => 'Stop', 'Name' => $this->Translate('Stop')]
            ];
            if (in_array($deviceType, ['Oven', 'CleaningRobot', 'Dryer', 'Washer', 'WasherDryer'])) {
                $associations[] = ['Value' => 'Pause', 'Name' => $this->Translate('Pause')];
            }
            if (in_array($deviceType, ['Oven', 'CleaningRobot', 'Dishwasher', 'Dryer', 'Washer', 'WasherDryer'])) {
                $associations[] = ['Value' => 'Resume', 'Name' => $this->Translate('Resume')];
            }
            $this->createAssociations($profileName, $associations);
        }
        $this->MaintainVariable('Control', $this->Translate('Control'), VARIABLETYPE_STRING, $profileName, $position, true);
        $this->EnableAction('Control');
    }

    private function getSelectedProgram()
    {
        $selectedProgram = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/selected'), true);
        return isset($selectedProgram['data']) ? $selectedProgram['data'] : false;
    }

    /**
     * Favorites (BSH.Common.Program.Favorite.001 ...) are stored on the appliance and never
     * listed under programs/available - the lookup always answers "Program not supported"
     * (SDK.Error.UnsupportedProgram, washer 09.12.2026). Their options come from
     * programs/selected or programs/active instead.
     */
    private function isFavoriteProgram($key)
    {
        return is_string($key) && preg_match('/^BSH\.Common\.Program\.Favorite\.\d+$/', $key) === 1;
    }

    private function getActiveProgramData()
    {
        $activeProgram = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/active'), true);
        return isset($activeProgram['data']) ? $activeProgram['data'] : false;
    }

    private function getProgram($key)
    {
        if ($this->isFavoriteProgram($key)) {
            $this->SendDebug(__FUNCTION__, sprintf('%s is a favorite, programs/available does not list it', $key), 0);
            return false;
        }
        $endpoint = 'homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/available/' . $key;
        $data = json_decode($this->requestFromParent($endpoint), true);
        return isset($data['data']) ? $data['data'] : false;
    }

    private function getOption($key)
    {
        if (in_array($key, self::EXCLUDE)) {
            return false;
        }
        $data = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/programs/selected/options/' . $key), true);
        return isset($data['data']) ? $data['data'] : false;
    }
    /**
     * @param string|array $program Der Programmschlüssel oder das bereits abgerufene Programmdaten-Array.
     */
    private function updateOptionValues($program)
    {
        if (!$program) {
            $this->setOptionsDisabled(true);
            $this->syncUseDurationVariable(false, 0);
            return;
        }
        $this->ensureProgramAssociation($program['key']);
        $this->SetValue('SelectedProgram', $program['key']);
        $this->updateOptionVariables($program);
        $optionKeys = [];
        $programOptions = isset($program['options']) && is_array($program['options']) ? $program['options'] : [];
        foreach ($programOptions as $option) {
            $ident = 'Option' . $this->getLastSnippet($option['key']);
            $optionKeys[$ident] = $option['key'];
            if (@IPS_GetObjectIDByIdent($ident, $this->InstanceID) && !IPS_GetObject($this->GetIDForIdent($ident))['ObjectIsHidden']) {
                if (isset($option['value'])) {
                    $value = $option['value'];
                } elseif (isset($option['constraints']['default'])) {
                    $value = $option['constraints']['default'];
                } elseif (isset($option['constraints']['allowedvalues']) && is_array($option['constraints']['allowedvalues']) && count($option['constraints']['allowedvalues']) > 0) {
                    $value = $option['constraints']['allowedvalues'][0];
                } else {
                    $this->SendDebug(__FUNCTION__, sprintf('Skipping option without usable value: %s', json_encode($option)), 0);
                    continue;
                }
                $debugValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;
                $this->SendDebug(__FUNCTION__, sprintf('Ident: %s, Value: %s', $ident, $debugValue), 0);
                $this->ensureOptionAssociation($ident, $value, $option['displayvalue'] ?? '');
                $this->SetValue($ident, $value);
            }
        }
        $this->WriteAttributeString('OptionKeys', json_encode($optionKeys));
    }

    /**
     * Mirrors BSH.Common.Root.ActiveProgram events into a read-only display variable.
     * Some appliances (e.g. hood fan run-on / interval venting) report the running
     * program only via ActiveProgram, never via SelectedProgram. The variable is
     * created on the first event, so it only shows up on devices that actually
     * report an active program. A null value (program finished) clears the display.
     */
    private function updateActiveProgram($value)
    {
        $ident = 'ActiveProgram';
        if (!@IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
            if (!is_string($value) || $value == '') {
                // Do not create the variable just to show "nothing running".
                return;
            }
        }
        if (is_string($value) && $value != '') {
            // Ensure a readable display name for the reported program. Some programs
            // never appear under programs/available (see EVENT_ONLY_PROGRAM_NAMES),
            // so createPrograms() cannot add them to the profile - e.g. a hob's
            // profile stays completely empty and the variable would show the raw key.
            $profileName = $this->ensureProgramAssociation($value);
            // Not only on creation: upgrades an ActiveProgram variable created
            // without a profile by an earlier build (MaintainVariable is idempotent).
            $this->MaintainVariable($ident, $this->Translate('Active Program'), VARIABLETYPE_STRING, $profileName, 2, true);
        }
        $newValue = is_string($value) ? $value : '';
        $changed = $this->GetValue($ident) != $newValue;
        $this->SetValue($ident, $newValue);
        $this->SendDebug(__FUNCTION__, $newValue != '' ? $newValue : '(cleared)', 0);
        if (!$changed) {
            return;
        }
        if ($newValue == '') {
            // Program finished - drop values buffered for it.
            $this->SetBuffer('PendingOptionValues', '');
            return;
        }
        // Locally operated appliances (e.g. hoods) report their program only via
        // ActiveProgram - no SelectedProgram event ever creates the option variables,
        // so trigger that from here. Decoupled from the event thread (see
        // RefreshSelectedProgram) and only on a program change, so repeated events
        // for the same program do not cost extra server requests.
        $this->RegisterOnceTimer('RefreshActiveProgramOptions', 'IPS_RequestAction($_IPS[\'TARGET\'], "RefreshActiveProgramOptions", "");');
    }

    /**
     * Makes sure the device-type Programs profile exists and contains an association
     * for the given program key, so ActiveProgram displays a readable name instead of
     * the raw key. Returns the profile name.
     */
    private function ensureProgramAssociation($key)
    {
        $profileName = 'HomeConnect.' . $this->ReadPropertyString('DeviceType') . '.Programs';
        if (!IPS_VariableProfileExists($profileName)) {
            IPS_CreateVariableProfile($profileName, VARIABLETYPE_STRING);
        }
        foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
            if ($association['Value'] === $key) {
                return $profileName;
            }
        }
        if (isset(self::EVENT_ONLY_PROGRAM_NAMES[$key])) {
            $displayName = $this->Translate(self::EVENT_ONLY_PROGRAM_NAMES[$key]);
        } elseif (preg_match('/^BSH\.Common\.Program\.Favorite\.(?P<number>\d+)$/', $key, $matches)) {
            // The snippet fallback would show the bare number ("003").
            $displayName = sprintf($this->Translate('Favorite %d'), (int) $matches['number']);
        } else {
            $displayName = $this->getReadableName($key);
        }
        IPS_SetVariableProfileAssociation($profileName, $key, $displayName, '', -1);
        return $profileName;
    }

    /**
     * Remembers an option value received via event while its variable does not exist
     * yet. refreshActiveProgramOptions() applies the buffered values once the
     * variables are created; without this, a freshly created option variable would
     * stay empty until the appliance sends the next change (e.g. the hood's venting
     * level, which is only reported again when the stage changes).
     */
    private function rememberPendingOptionValue($ident, $value)
    {
        $pending = json_decode($this->GetBuffer('PendingOptionValues'), true);
        if (!is_array($pending)) {
            $pending = [];
        }
        $pending[$ident] = $value;
        $this->SetBuffer('PendingOptionValues', json_encode($pending));
    }

    /**
     * Creates the option variables for the program reported via ActiveProgram. Hoods
     * (and other locally operated appliances) never send a SelectedProgram event, so
     * the regular option refresh does not run for them and events like VentingLevel
     * had no variable to update. Uses the available-program metadata (one server
     * request per program change) for proper profiles and constraints and
     * deliberately leaves SelectedProgram untouched - its value feeds the Start
     * payload. Undocumented runtime programs (e.g. an oven's ContinueCooking) are
     * not listed under programs/available; then nothing is created and - unlike the
     * selected-program path - nothing is cleared either.
     */
    private function refreshActiveProgramOptions()
    {
        if ($this->ReadPropertyString('HaID') == '' || !@IPS_GetObjectIDByIdent('ActiveProgram', $this->InstanceID)) {
            return;
        }
        $key = $this->GetValue('ActiveProgram');
        if (!is_string($key) || $key == '') {
            return;
        }
        // Only add options here, never hide: the appliance answers programs/available
        // depending on its operation state. While running, a dishwasher lists neither
        // StartInRelative nor HygienePlus, and hiding them dropped the start time of
        // the next start (nuc, 02.11.2026).
        // A running program is often not listed under programs/available - a washer
        // answers "Program currently not available", a favorite is never listed. Then the
        // running program itself (programs/active) supplies options, values and
        // displayvalues.
        if ($this->isFavoriteProgram($key) || !$this->updateOptionVariables($key, false, false)) {
            $activeProgram = $this->getActiveProgramData();
            if (!$activeProgram) {
                return;
            }
            // programs/active also lists progress and remaining time. They have their own
            // status variables (UPDATE_OPTIONS), not option variables.
            $options = isset($activeProgram['options']) && is_array($activeProgram['options']) ? $activeProgram['options'] : [];
            $activeProgram['options'] = [];
            foreach ($options as $option) {
                if (isset($option['key'], $option['value']) && in_array($option['key'], self::UPDATE_OPTIONS)) {
                    $this->createVariableByData($option);
                } else {
                    $activeProgram['options'][] = $option;
                }
            }
            if ($this->updateOptionVariables($activeProgram, false, false) === false) {
                return;
            }
            $this->applyActiveOptionValues($activeProgram);
        }
        $pending = json_decode($this->GetBuffer('PendingOptionValues'), true);
        $this->SetBuffer('PendingOptionValues', '');
        if (!is_array($pending)) {
            return;
        }
        foreach ($pending as $ident => $value) {
            if (@IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
                $this->ensureOptionAssociation($ident, $value);
                $this->SetValue($ident, $value);
            }
        }
    }

    /**
     * Build 40 passed the progress and remaining time of programs/active to the option
     * handling, which created OptionRemainingProgramTime/OptionProgramProgress next to
     * the real status variables (with an action and value 0). Remove them again - unless
     * someone archived them in the meantime.
     */
    private function removeMisplacedStatusOptions()
    {
        foreach (self::UPDATE_OPTIONS as $key) {
            $ident = 'Option' . $this->getLastSnippet($key);
            $variableID = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
            if ($variableID && IPS_VariableExists($variableID) && !$this->isArchived($variableID)) {
                $this->SendDebug(__FUNCTION__, sprintf('Removing %s (#%d), it is a status variable', $ident, $variableID), 0);
                $this->UnregisterVariable($ident);
            }
        }
    }

    private function applyActiveOptionValues(array $program)
    {
        $options = isset($program['options']) && is_array($program['options']) ? $program['options'] : [];
        foreach ($options as $option) {
            if (!isset($option['key']) || !array_key_exists('value', $option) || in_array($option['key'], self::UPDATE_OPTIONS)) {
                continue;
            }
            $ident = 'Option' . $this->getLastSnippet($option['key']);
            if (!@IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
                continue;
            }
            $this->ensureOptionAssociation($ident, $option['value'], $option['displayvalue'] ?? '');
            $this->SetValue($ident, $option['value']);
        }
    }

    /**
     * Makes sure a string option value has an association in the variable's profile, so
     * it never shows the raw key. Values can arrive via event before any program listing
     * them was loaded (forum t/124612 #554). Program keys (e.g. a favorite's BaseProgram)
     * reuse the name from the Programs profile. Otherwise the displayvalue the API sends
     * along is used ("1000 U/min"), the last key snippet ("RPM1000") only without one.
     * Favorites have no programs/available entry, so their option values reach the
     * profile only this way - a snippet name from earlier is replaced by the displayvalue.
     */
    private function ensureOptionAssociation($ident, $value, $displayValue = '')
    {
        if (!is_string($value) || $value == '') {
            return;
        }
        $variable = IPS_GetVariable($this->GetIDForIdent($ident));
        $profileName = $variable['VariableProfile'];
        if ($profileName == '' || !IPS_VariableProfileExists($profileName)) {
            return;
        }
        $profile = IPS_GetVariableProfile($profileName);
        if ($profile['ProfileType'] != VARIABLETYPE_STRING) {
            return;
        }
        $snippetName = $this->getLastSnippet($value);
        $displayValue = is_string($displayValue) ? $displayValue : '';
        foreach ($profile['Associations'] as $association) {
            if ($association['Value'] !== $value) {
                continue;
            }
            if ($association['Name'] === $snippetName && $displayValue !== '' && $displayValue !== $snippetName) {
                $this->SendDebug(__FUNCTION__, sprintf('Renamed %s => %s in %s', $value, $displayValue, $profileName), 0);
                IPS_SetVariableProfileAssociation($profileName, $value, $displayValue, $association['Icon'], $association['Color']);
            }
            return;
        }
        $displayName = $displayValue !== '' ? $displayValue : $snippetName;
        $programsProfile = 'HomeConnect.' . $this->ReadPropertyString('DeviceType') . '.Programs';
        if (IPS_VariableProfileExists($programsProfile)) {
            foreach (IPS_GetVariableProfile($programsProfile)['Associations'] as $association) {
                if ($association['Value'] === $value) {
                    $displayName = $association['Name'];
                    break;
                }
            }
        }
        $this->SendDebug(__FUNCTION__, sprintf('Added %s => %s to %s', $value, $displayName, $profileName), 0);
        IPS_SetVariableProfileAssociation($profileName, $value, $displayName, '', -1);
    }

    /**
     * Enrich selected program data with the available-program metadata so variable
     * creation can rely on stable option types and constraints while keeping the
     * current selected values.
     *
     * @param string|array $program
     */
    private function resolveProgramData($program)
    {
        if (!is_array($program)) {
            return $this->getProgram($program);
        }

        if (!isset($program['key'])) {
            return $program;
        }

        $resolvedProgram = $this->getProgram($program['key']);
        if (!is_array($resolvedProgram)) {
            return $program;
        }

        $selectedOptions = [];
        $programOptions = isset($program['options']) && is_array($program['options']) ? $program['options'] : [];
        foreach ($programOptions as $option) {
            if (!isset($option['key'])) {
                continue;
            }
            $selectedOptions[$option['key']] = $option;
        }

        if (!isset($resolvedProgram['options']) || !is_array($resolvedProgram['options'])) {
            return $resolvedProgram;
        }

        foreach ($resolvedProgram['options'] as &$option) {
            if (!isset($option['key']) || !isset($selectedOptions[$option['key']])) {
                continue;
            }

            $selectedOption = $selectedOptions[$option['key']];
            if (array_key_exists('value', $selectedOption)) {
                $option['value'] = $selectedOption['value'];
            }
            if (isset($selectedOption['displayvalue'])) {
                $option['displayvalue'] = $selectedOption['displayvalue'];
            }
            if (isset($selectedOption['name'])) {
                $option['name'] = $selectedOption['name'];
            }
            if (isset($selectedOption['unit'])) {
                $option['unit'] = $selectedOption['unit'];
            }
        }

        return $resolvedProgram;
    }

    private function createStates($states = '')
    {
        if (!$states) {
            $data = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/status'), true);
            if (isset($data['error'])) {
                // Home Connect answers /status of an offline appliance with this error.
                // Other errors (e.g. 429) say nothing about the connection.
                if (($data['error']['key'] ?? '') === 'SDK.Error.HomeAppliance.Connection.Initialization.Failed') {
                    $this->setConnected(false);
                }
                return false;
            }
            $this->setConnected(true);
        } else {
            $data = $states;
        }
        $this->SendDebug(__FUNCTION__, json_encode($data), 0);
        if (isset($data['data']['status'])) {
            foreach ($data['data']['status'] as $state) {
                $ident = $this->getLastSnippet($state['key']);
                //Skip remote control states and transfer to attributess
                if (in_array($state['key'], self::RESTRICTIONS)) {
                    $this->createVariableByData($state);
                    continue;
                }
                $value = $state['value'];

                $profileName = str_replace('BSH', 'HomeConnect', $state['key']);
                $variableType = $this->getVariableType($value);
                if ($variableType == VARIABLETYPE_FLOAT) {
                    $profileName = $profileName . '.f';
                }
                if (@IPS_GetObjectIDByIdent($ident, $this->InstanceID)) {
                    $existingType = IPS_GetVariable($this->GetIDForIdent($ident))['VariableType'];
                    if (($existingType == VARIABLETYPE_FLOAT && $variableType == VARIABLETYPE_INTEGER) ||
                    ($existingType == VARIABLETYPE_INTEGER && $variableType == VARIABLETYPE_FLOAT)) {
                        if ($existingType == VARIABLETYPE_FLOAT) {
                            $profileName = $profileName . '.f';
                        }
                        if (!IPS_VariableProfileExists($profileName)) {
                            IPS_CreateVariableProfile($profileName, VARIABLETYPE_FLOAT);
                        }
                        if (isset($state['unit'])) {
                            IPS_SetVariableProfileText($profileName, '', ' ' . $state['unit']);
                        }
                        $variableDisplayName = isset($state['name']) ? $state['name'] : $this->splitCamelCase($ident);
                        $this->MaintainVariable($ident, $variableDisplayName, VARIABLETYPE_FLOAT, $profileName, 0, true);
                        $this->SetValue($ident, $value);
                        continue;
                    }
                }

                if (!IPS_VariableProfileExists($profileName)) {
                    IPS_CreateVariableProfile($profileName, $variableType);
                }
                switch ($variableType) {
                    case VARIABLETYPE_STRING:
                        $this->addAssociation($profileName, $value, isset($state['displayvalue']) ? $state['displayvalue'] : $this->splitCamelCase($this->getLastSnippet($state['value'])));
                        break;

                    case VARIABLETYPE_FLOAT:
                        IPS_SetVariableProfileDigits($profileName, 2);
                        // Only float needs decimal places but both need suffixes
                        // No break. Add additional comment above this line if intentional
                    case VARIABLETYPE_INTEGER:
                        if (isset($state['unit'])) {
                            IPS_SetVariableProfileText($profileName, '', ' ' . $state['unit']);
                        }
                        break;

                    default:
                        break;

                }
                $variableDisplayName = isset($state['name']) ? $state['name'] : $this->splitCamelCase($ident);
                $this->MaintainVariable($ident, $variableDisplayName, $variableType, $profileName, 0, true);
                $this->SetValue($ident, $value);
            }
            return true;
        }
    }

    private function addAssociation($profileName, $value, $name)
    {
        foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
            if ($association['Value'] == $value) {
                return;
            }
        }
        IPS_SetVariableProfileAssociation($profileName, $value, $name, '', -1);
    }

    private function getLastSnippet($string)
    {
        return substr($string, strrpos($string, '.') + 1, strlen($string) - strrpos($string, '.'));
    }

    /**
     * Readable name built from the last key snippet for keys without a known name
     * (SaltNearlyEmpty -> "Salt Nearly Empty", Eco50 -> "Eco 50"). Digits form a word of
     * their own; a capital right after a digit belongs to it (HotAir3D -> "Hot Air 3D").
     */
    private function getReadableName(string $key): string
    {
        return trim(preg_replace('/(?<=[a-z])(?=[A-Z0-9])|(?<=[0-9])(?=[A-Z][a-z])/', ' ', $this->getLastSnippet($key)));
    }

    private function createAssociations($profileName, $associations)
    {
        foreach ($associations as $association) {
            IPS_SetVariableProfileAssociation($profileName, $association['Value'], $this->Translate($association['Name']), '', -1);
        }
    }

    private function setupSettings()
    {
        $allSettings = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/settings'), true);
        $this->SendDebug(__FUNCTION__, sprintf('allSettings: %s', json_encode($allSettings)), 0);
        if (isset($allSettings['data']['settings'])) {
            $availableSettings = json_decode($this->ReadAttributeString('Settings'), true);
            $position = 0;
            foreach ($allSettings['data']['settings'] as $setting) {
                $value = $setting['value'];
                $ident = $this->getLastSnippet($setting['key']);

                //Add setting to available settings
                if (!isset($availableSettings[$ident])) {
                    $availableSettings[$ident] = ['key' => $setting['key']];
                }
                $this->SendDebug(__FUNCTION__, sprintf('setting: %s', json_encode($setting)), 0);
                //Create variable accordingly
                $profileName = str_replace('BSH', 'HomeConnect', $setting['key']);
                if ($ident == 'PowerState') {
                    $profileName .= '.' . $this->ReadPropertyString('DeviceType');
                }
                $variableType = $this->getVariableType($value);
                $settingDetails = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/settings/' . $setting['key']), true);
                if (!isset($settingDetails['data'])) {
                    continue;
                }
                $this->createVariableFromConstraints($profileName, $settingDetails['data'], 'Setting', $position);
                $position++;
                $this->SetValue($ident, $value);
            }

            $this->WriteAttributeString('Settings', json_encode($availableSettings));
        }
    }

    private function createVariableByData($data)
    {
        $ident = $this->getLastSnippet($data['key']);
        $displayName = isset($data['name']) ? $data['name'] : $this->Translate($ident);
        $profileName = in_array($data['key'], self::RESTRICTIONS) ? 'HomeConnect.YesNo' : str_replace('BSH', 'HomeConnect', $data['key']);
        $profile = IPS_VariableProfileExists($profileName) ? $profileName : '';
        $this->MaintainVariable($ident, $displayName, $this->getVariableType($data['value']), $profile, 0, true);
        $this->SetValue($ident, $data['value']);
    }

    private function getVariableType($value)
    {
        switch (gettype($value)) {
            case 'double':
                return VARIABLETYPE_FLOAT;

            case 'integer':
                return VARIABLETYPE_INTEGER;

            case 'boolean':
                return VARIABLETYPE_BOOLEAN;

            default:
                return VARIABLETYPE_STRING;
        }
    }

    private function splitCamelCase($string)
    {
        preg_match_all('/(?:^|[A-Z])[a-z]+/', $string, $matches);
        return $this->Translate(implode(' ', $matches[0]));
    }

    private function createVariableFromConstraints($profileName, $data, $attribute, $position)
    {
        $this->SendDebug(__FUNCTION__, sprintf('profileName: %s, attribute: %s, position: %s, data: %s', $profileName, $attribute, $position, json_encode($data)), 0);

        $ident = $this->getLastSnippet($data['key']);
        if ($attribute == 'Option') {
            $ident = $attribute . $ident;
        }

        if (isset($data['type'])) {
            $variableType = $this->mapConstraintTypeToVariableType($data['type']);
        } else {
            $variableType = $this->inferConstraintVariableType($data);
            $this->SendDebug(__FUNCTION__, sprintf('Missing type for %s, inferred variable type: %d', $data['key'], $variableType), 0);
        }
        switch ($variableType) {
            case VARIABLETYPE_INTEGER:
            case VARIABLETYPE_FLOAT:
                $constraints = isset($data['constraints']) && is_array($data['constraints']) ? $data['constraints'] : [];
                if (!IPS_VariableProfileExists($profileName)) {
                    //Create profile
                    IPS_CreateVariableProfile($profileName, $variableType);
                }
                $existingProfileType = IPS_GetVariableProfile($profileName)['ProfileType'];
                if ($existingProfileType === VARIABLETYPE_INTEGER && $variableType === VARIABLETYPE_FLOAT) {
                    // An integer profile would cut the float values (4.5 °C -> 4). Give them a
                    // float profile of their own, as createStates does, and leave the existing
                    // profile alone. The other direction is lossless and follows the profile.
                    $this->SendDebug(__FUNCTION__, sprintf('Profile %s exists as integer; using %s.f for the float values', $profileName, $profileName), 0);
                    $profileName .= '.f';
                    if (!IPS_VariableProfileExists($profileName)) {
                        IPS_CreateVariableProfile($profileName, VARIABLETYPE_FLOAT);
                    }
                    $existingProfileType = IPS_GetVariableProfile($profileName)['ProfileType'];
                }
                if ($existingProfileType === $variableType) {
                    IPS_SetVariableProfileText($profileName, '', isset($data['unit']) ? ' ' . $data['unit'] : '');
                    $min = isset($constraints['min']) ? $constraints['min'] : 0;
                    $max = isset($constraints['max']) ? $constraints['max'] : 86340;
                    IPS_SetVariableProfileValues($profileName, $min, $max, isset($constraints['stepsize']) ? $constraints['stepsize'] : 1);
                    $this->SendDebug('UpdatedProfile', $min . ' - ' . $max, 0);
                } else {
                    // A profile with this name already exists with another type - non-numeric
                    // (modifying its values would emit "String profiles cannot be modified")
                    // or the other numeric type (Symcon rejects a variable whose type does
                    // not match its profile). Keep the existing profile and match the
                    // variable to it instead of fighting the type.
                    $this->SendDebug(__FUNCTION__, sprintf('Profile %s already exists as type %d; skipping profile setup', $profileName, $existingProfileType), 0);
                    $variableType = $existingProfileType;
                }
                break;

            case VARIABLETYPE_BOOLEAN:
                $profileName = 'HomeConnect.YesNo';
                break;

            default:
                $constraints = isset($data['constraints']) && is_array($data['constraints']) ? $data['constraints'] : [];
                $variableType = VARIABLETYPE_STRING;
                if (!IPS_VariableProfileExists($profileName)) {
                    //Create profile
                    IPS_CreateVariableProfile($profileName, $variableType);
                }
                //Add potential new options
                $newAssociations = [];
                $allowedValues = isset($constraints['allowedvalues']) && is_array($constraints['allowedvalues']) ? $constraints['allowedvalues'] : [];
                $displayValues = isset($constraints['displayvalues']) && is_array($constraints['displayvalues']) ? $constraints['displayvalues'] : [];
                if ($allowedValues === []) {
                    // No value list - e.g. a favorite, whose options come from programs/selected
                    // or programs/active without constraints. Comparing against an empty list
                    // used to clear the whole profile on every selection; keep it instead,
                    // ensureOptionAssociation() adds the current value.
                    break;
                }
                for ($i = 0, $size = count($allowedValues); $i < $size; $i++) {
                    $displayName = isset($displayValues[$i]) ? $displayValues[$i] : $this->getLastSnippet($allowedValues[$i]);
                    $newAssociations[$allowedValues[$i]] = $displayName;
                }
                $newAssociations = $this->sortAssociations($data['key'], $newAssociations);

                //Get current options from profile
                $oldAssociations = [];
                foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
                    $oldAssociations[$association['Value']] = $association['Name'];
                }
                //Only refresh the profile if changes occured
                $diffold = array_diff_assoc($oldAssociations, $newAssociations);
                $diffnew = array_diff_assoc($newAssociations, $oldAssociations);
                if ($diffold || $diffnew) {
                    //Clear profile if it exists
                    foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
                        IPS_SetVariableProfileAssociation($profileName, $association['Value'], '', '', -1);
                    }
                    foreach ($newAssociations as $value => $name) {
                        IPS_SetVariableProfileAssociation($profileName, $value, $name, '', -1);
                    }
                }
                break;

        }

        //Create variable with created profile
        $variableID = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
        $readOnlyOption = $attribute == 'Option' && $this->isReadOnlyOption($data);
        if ($variableID) {
            $this->checkVariableType($ident, $variableID, $variableType);
            // Earlier builds gave every option an action, so the forecasts could be
            // "changed" in the visualization and the API rejected it.
            if ($readOnlyOption && IPS_GetVariable($variableID)['VariableAction'] > 0) {
                $this->DisableAction($ident);
            }
        } else {
            $displayName = isset($data['name']) ? $data['name'] : $ident;
            $this->MaintainVariable($ident, $displayName, $variableType, $profileName, $position, true);
            if (strpos(strtolower($data['key']), 'setting') != false) {
                if (isset($data['constraints']['access']) && strpos(strtolower($data['constraints']['access']), 'write') != false) {
                    $this->EnableAction($ident);
                }
            } elseif (!$readOnlyOption) {
                $this->EnableAction($ident);
            }
        }
    }

    private function isReadOnlyOption($data)
    {
        if (in_array($data['key'], self::READ_ONLY_OPTIONS, true)) {
            return true;
        }
        return isset($data['constraints']['access']) && strtolower($data['constraints']['access']) === 'read';
    }

    private function mapConstraintTypeToVariableType($type)
    {
        switch ($type) {
            case 'Int':
                return VARIABLETYPE_INTEGER;

            case 'Double':
                return VARIABLETYPE_FLOAT;

            case 'Boolean':
                return VARIABLETYPE_BOOLEAN;

            default:
                return VARIABLETYPE_STRING;
        }
    }

    private function inferConstraintVariableType($data)
    {
        if (array_key_exists('value', $data)) {
            return $this->getVariableType($data['value']);
        }

        $constraints = isset($data['constraints']) && is_array($data['constraints']) ? $data['constraints'] : [];

        if (array_key_exists('default', $constraints)) {
            return $this->getVariableType($constraints['default']);
        }

        if (isset($constraints['allowedvalues']) && is_array($constraints['allowedvalues']) && count($constraints['allowedvalues']) > 0) {
            return $this->getVariableType($constraints['allowedvalues'][0]);
        }

        foreach (['min', 'max', 'stepsize'] as $numericConstraint) {
            if (!isset($constraints[$numericConstraint]) || !is_numeric($constraints[$numericConstraint])) {
                continue;
            }

            if ((float) $constraints[$numericConstraint] != (int) $constraints[$numericConstraint]) {
                return VARIABLETYPE_FLOAT;
            }

            return VARIABLETYPE_INTEGER;
        }

        return VARIABLETYPE_STRING;
    }

    private function switchable()
    {
        $restrictions = $this->getAvailableRestrictions();
        $switchable = true;
        foreach ($restrictions as $restriction) {
            $value = $this->GetValue($restriction);
            if ($restriction != 'LocalControlActive') {
                $switchable = $value;
            } else {
                $switchable = !$value;
            }
            if (!$switchable) {
                return false;
            }
        }
        return true;
    }

    private function getValidOptions()
    {
        $children = IPS_GetChildrenIDs($this->InstanceID);
        $options = [];
        foreach ($children as $child) {
            $object = IPS_GetObject($child);
            if (strpos($object['ObjectIdent'], 'Option') !== false) {
                if ($object['ObjectIsHidden'] == false) {
                    $options[$object['ObjectIdent']] = str_replace('Option', '', $object['ObjectIdent']);
                }
            }
        }

        return $options;
    }

    private function setOptionsDisabled($disabled)
    {
        $options = $this->getValidOptions();
        foreach ($options as $ident => $key) {
            IPS_SetDisabled($this->GetIDForIdent($ident), $disabled);
        }
    }

    private function getAvailableRestrictions()
    {
        $restrictions = [];
        foreach (self::RESTRICTIONS as $restriction) {
            if (@IPS_GetObjectIDByIdent($this->getLastSnippet($restriction), $this->InstanceID)) {
                $restrictions[] = $this->getLastSnippet($restriction);
            }
        }
        return $restrictions;
    }

    private function createEventProfile()
    {
        $deviceType = $this->ReadPropertyString('DeviceType');
        if ($deviceType) {
            $this->SendDebug('Profile', 'HomeConnect.Event.' . $deviceType, 0);
            if (!IPS_VariableProfileExists('HomeConnect.Event.' . $deviceType)) {
                IPS_CreateVariableProfile('HomeConnect.Event.' . $deviceType, VARIABLETYPE_STRING);
                $this->createAssociations('HomeConnect.Event.' . $deviceType, $this->getEventAssociations($deviceType));
            }
        }
    }

    /**
     * The profile is created only once, so events added in later builds (or not known at
     * all) would show "N/A" on existing installations. Adds a missing association when the
     * event arrives: known events get their translated name, unknown ones a readable name
     * built from the key (SaltNearlyEmpty -> "Salt Nearly Empty").
     */
    private function ensureEventAssociation(string $key): void
    {
        $profileName = IPS_GetVariable($this->GetIDForIdent('Event'))['VariableProfile'];
        if ($profileName == '' || !IPS_VariableProfileExists($profileName)) {
            return;
        }
        $fallbackName = $this->getReadableName($key);
        $displayName = $fallbackName;
        foreach ($this->getEventAssociations($this->ReadPropertyString('DeviceType')) as $association) {
            if ($association['Value'] === $key) {
                $displayName = $this->Translate($association['Name']);
                break;
            }
        }
        foreach (IPS_GetVariableProfile($profileName)['Associations'] as $association) {
            if ($association['Value'] !== $key) {
                continue;
            }
            // Keep names the user may have changed. Only a name the fallback built while
            // the event was still unknown is replaced once a later build knows the event
            // (e.g. "IDos 1 Fill Level Poor" -> "i-Dos 1 Fill Level Low").
            if ($association['Name'] !== $fallbackName || $displayName === $fallbackName) {
                return;
            }
            break;
        }
        $this->SendDebug(__FUNCTION__, sprintf('Set %s => %s in %s', $key, $displayName, $profileName), 0);
        IPS_SetVariableProfileAssociation($profileName, $key, $displayName, '', -1);
    }

    /**
     * An event without a description used to write its raw data to the log on every
     * repetition - the i-Dos fill level warning, for example, is repeated by the washer
     * for every program. Log each unknown key once per instance (so it can be reported
     * and added), every further occurrence only goes to the debug.
     */
    private function logUnknownEventOnce(string $key, string $rawData): void
    {
        $this->SendDebug('UnknownEvent', $rawData, 0);
        $logged = json_decode($this->ReadAttributeString('LoggedUnknownEvents'), true);
        if (!is_array($logged)) {
            $logged = [];
        }
        if (in_array($key, $logged, true)) {
            return;
        }
        $logged[] = $key;
        $this->WriteAttributeString('LoggedUnknownEvents', json_encode($logged));
        $this->LogMessage(sprintf($this->Translate('Unknown event %s (logged once). Data: %s'), $key, $rawData), KL_NOTIFY);
    }

    private function getEventAssociations(string $deviceType): array
    {
        $associations = [];
        if (in_array($deviceType, ['Dishwasher', 'CleaningRobot', 'CookProcessor'])) {
            $associations[] = ['Value' => 'BSH.Common.Event.ProgramAborted', 'Name' => 'Program Aborted'];
        }
        if (in_array($deviceType, ['Dishwasher'])) {
            $associations[] = ['Value' => 'Dishcare.Dishwasher.Event.RinseAidNearlyEmpty', 'Name' => 'Please fill RinseAid tank'];
            $associations[] = ['Value' => 'Dishcare.Dishwasher.Event.SaltNearlyEmpty', 'Name' => 'Please fill salt'];
        }
        if (in_array($deviceType, ['Washer', 'WasherDryer'])) {
            $associations[] = ['Value' => 'LaundryCare.Washer.Event.IDos1FillLevelPoor', 'Name' => 'i-Dos 1 Fill Level Low'];
            $associations[] = ['Value' => 'LaundryCare.Washer.Event.IDos2FillLevelPoor', 'Name' => 'i-Dos 2 Fill Level Low'];
        }
        if (in_array($deviceType, ['Oven', 'Dishwasher', 'Washer', 'Dryer', 'WasherDryer', 'Cooktop', 'Hood', 'CleaningRobot', 'CookProcessor'])) {
            $associations[] = ['Value' => 'BSH.Common.Event.ProgramFinished', 'Name' => 'Program Finished'];
        }
        if (in_array($deviceType, ['Oven',  'Cooktop'])) {
            $associations[] = ['Value' => 'BSH.Common.Event.AlarmClockElapsed', 'Name' => 'Alarm Clock Elapsed'];
            $associations[] = ['Value' => 'BSH.Common.Event.PreheatFinished', 'Name' => 'Pre-heat Finished'];
        }
        if (in_array($deviceType, ['Hob'])) {
            $associations[] = ['Value' => 'BSH.Common.Event.ProgramFinished', 'Name' => 'Program Finished'];
            $associations[] = ['Value' => 'BSH.Common.Event.AlarmClockElapsed', 'Name' => 'Alarm Clock Elapsed'];
        }
        if (in_array($deviceType, ['CoffeeMaker'])) {
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.BeanContainerEmpty', 'Name' => 'Bean Container Empty'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.WaterTankEmpty', 'Name' => 'Water Tank Empty'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DripTrayFull', 'Name' => 'Drip Tray Full'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeDescaled', 'Name' => 'Please descale device'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceDescalingOverdue', 'Name' => 'Descaling overdue'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceDescalingBlockage', 'Name' => 'Device blocked because of descaling overdue'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeCleaned', 'Name' => 'Please clean device'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceCleaningOverdue', 'Name' => 'Cleaning overdue'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceShouldBeCalcNCleaned', 'Name' => 'Please calc n clean device'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceCalcNCleanOverdue', 'Name' => 'Device calc n clean overdue'];
            $associations[] = ['Value' => 'ConsumerProducts.CoffeeMaker.Event.DeviceCalcNCleanBlockage', 'Name' => 'Device blocked because of calc n clean overdue'];
        }
        if (in_array($deviceType, ['FridgeFreezer', 'Freezer'])) {
            $associations[] = ['Value' => 'Refrigeration.FridgeFreezer.Event.DoorAlarmFreezer', 'Name' => 'Door Alarm Freezer'];
            $associations[] = ['Value' => 'Refrigeration.FridgeFreezer.Event.TemperatureAlarmFreezer', 'Name' => 'Temperature Alarm Freezer'];
        }
        if (in_array($deviceType, ['FridgeFreezer', 'Refrigerator'])) {
            $associations[] = ['Value' => 'Refrigeration.FridgeFreezer.Event.DoorAlarmRefrigerator', 'Name' => 'Door Alarm Refrigerator'];
        }
        if (in_array($deviceType, ['CleaningRobot'])) {
            $associations[] = ['Value' => 'ConsumerProducts.CleaningRobot.Event.EmptyDustBoxAndCleanFilter', 'Name' => 'Empty Dust Box and Clean Filter'];
            $associations[] = ['Value' => 'ConsumerProducts.CleaningRobot.Event.RobotIsStuck', 'Name' => 'Robot is Stuck'];
            $associations[] = ['Value' => 'ConsumerProducts.CleaningRobot.Event.DockingStationNotFound', 'Name' => 'Docking Station not Found'];
        }
        return $associations;
    }

    private function executeApplicanceCommand($command)
    {
        $availableCommands = $this->getAvailableCommands();
        $commandAvailable = function () use ($command, $availableCommands)
        {
            foreach ($availableCommands as $availableCommand) {
                if ($availableCommand['key'] == $command) {
                    return true;
                }
            }
            return false;
        };
        if (!$commandAvailable()) {
            echo $this->Translate('Action can currently not be performed');
            return false;
        }
        $payload = [
            'data' => [
                'key'  => $command,
                'value'=> true
            ]
        ];
        $this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/commands/' . $command, json_encode($payload));
        return true;
    }

    private function responseHasError($response)
    {
        if (!is_string($response)) {
            return true;
        }

        if ($response === '') {
            return false;
        }

        $decodedResponse = json_decode($response, true);
        if (!is_array($decodedResponse)) {
            return true;
        }

        return isset($decodedResponse['error']);
    }

    private function buildParentResponseError(string $key, string $description): string
    {
        return json_encode([
            'error' => [
                'key'         => $key,
                'description' => $description
            ]
        ]);
    }

    private function sortAssociations($key, array $associations)
    {
        if ($key !== 'BSH.Common.Setting.PowerState') {
            return $associations;
        }

        $preferredOrder = [
            'BSH.Common.EnumType.PowerState.MainsOff',
            'BSH.Common.EnumType.PowerState.Off',
            'BSH.Common.EnumType.PowerState.Standby',
            'BSH.Common.EnumType.PowerState.On'
        ];

        $sortedAssociations = [];
        foreach ($preferredOrder as $preferredValue) {
            if (isset($associations[$preferredValue])) {
                $sortedAssociations[$preferredValue] = $associations[$preferredValue];
                unset($associations[$preferredValue]);
            }
        }

        foreach ($associations as $value => $name) {
            $sortedAssociations[$value] = $name;
        }

        return $sortedAssociations;
    }

    /**
     * Existing variables are never re-typed here (MaintainVariable would silently delete
     * and recreate them with a new ID). Variables created by older builds therefore keep
     * their old type - e.g. boolean options as String showing "False" - and the module
     * remembers them so the configuration form can offer to recreate them.
     */
    private function checkVariableType(string $ident, int $variableID, int $expectedType): void
    {
        $actualType = IPS_GetVariable($variableID)['VariableType'];
        $mismatches = $this->readTypeMismatches();
        if ($actualType === $expectedType) {
            if (isset($mismatches[$ident])) {
                unset($mismatches[$ident]);
                $this->writeTypeMismatches($mismatches);
            }
            return;
        }
        if (($mismatches[$ident] ?? null) === $expectedType) {
            return;
        }
        $this->SendDebug(__FUNCTION__, sprintf('%s is %s, the API reports %s', $ident, self::VARIABLE_TYPE_NAMES[$actualType], self::VARIABLE_TYPE_NAMES[$expectedType]), 0);
        $mismatches[$ident] = $expectedType;
        $this->writeTypeMismatches($mismatches);
    }

    private function readTypeMismatches(): array
    {
        $mismatches = json_decode($this->ReadAttributeString('TypeMismatches'), true);
        return is_array($mismatches) ? $mismatches : [];
    }

    private function writeTypeMismatches(array $mismatches): void
    {
        $this->WriteAttributeString('TypeMismatches', json_encode((object) $mismatches));
    }

    private function isArchived(int $variableID): bool
    {
        $archiveIDs = IPS_GetInstanceListByModuleID(self::ARCHIVE_CONTROL);
        return count($archiveIDs) > 0 && AC_GetLoggingStatus($archiveIDs[0], $variableID);
    }

    private function getTypeMismatchRows(): array
    {
        $rows = [];
        foreach ($this->readTypeMismatches() as $ident => $expectedType) {
            $variableID = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
            if (!$variableID || !IPS_VariableExists($variableID)) {
                continue;
            }
            $actualType = IPS_GetVariable($variableID)['VariableType'];
            if ($actualType === $expectedType) {
                continue;
            }
            $rows[] = [
                'Name'     => IPS_GetName($variableID),
                'ID'       => $variableID,
                'Current'  => self::VARIABLE_TYPE_NAMES[$actualType],
                'Expected' => self::VARIABLE_TYPE_NAMES[$expectedType],
                'Archive'  => $this->isArchived($variableID) ? $this->Translate('archived - is kept') : ''
            ];
        }
        return $rows;
    }

    private function getTypeMismatchFormElements(): array
    {
        $rows = $this->getTypeMismatchRows();
        if (count($rows) === 0) {
            return [];
        }

        return [[
            'type'     => 'ExpansionPanel',
            'caption'  => sprintf($this->Translate('Variables with outdated type (%d)'), count($rows)),
            'expanded' => true,
            'items'    => [
                ['type' => 'Label', 'caption' => $this->Translate('These variables were created by an older version with another type and therefore show raw values (e.g. "False" instead of "No").')],
                ['type' => 'Label', 'caption' => $this->Translate('Recreating deletes them and creates them again with new IDs. Links, scripts and events using them have to be adjusted afterwards. Archived variables are kept - disable their archiving first.')],
                [
                    'type'     => 'List',
                    'name'     => 'TypeMismatches',
                    'rowCount' => min(count($rows), 10),
                    'columns'  => [
                        ['caption' => 'Name', 'name' => 'Name', 'width' => 'auto'],
                        ['caption' => 'ID', 'name' => 'ID', 'width' => '80px'],
                        ['caption' => 'Current type', 'name' => 'Current', 'width' => '120px'],
                        ['caption' => 'Expected type', 'name' => 'Expected', 'width' => '120px'],
                        ['caption' => 'Archive', 'name' => 'Archive', 'width' => '180px']
                    ],
                    'values' => $rows
                ],
                [
                    'type'    => 'Button',
                    'name'    => 'RecreateMismatchedVariables',
                    'caption' => 'Recreate variables',
                    'confirm' => 'The listed variables (except archived ones) are deleted and created again with new IDs. Continue?',
                    'onClick' => 'HC_RecreateMismatchedVariables($id);'
                ],
                ['type' => 'Label', 'name' => 'TypeMismatchResult', 'caption' => '', 'visible' => false]
            ]
        ]];
    }

    private function getAvailableCommands()
    {
        $commands = json_decode($this->requestFromParent('homeappliances/' . $this->ReadPropertyString('HaID') . '/commands'), true);
        return isset($commands['data']['commands']) ? $commands['data']['commands'] : [];
    }
}
