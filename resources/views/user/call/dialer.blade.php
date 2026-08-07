@extends('user.layouts.master')

@section('title','Dialer')

@section('page_style')
<style>
    .dialer-wrap {
        max-width: 430px;
        margin: 0 auto;
    }

    .dialer-display {
        height: 58px;
        font-size: 24px;
        text-align: center;
        letter-spacing: 1px;
    }

    .dialer-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .dialer-key {
        height: 72px;
        font-size: 26px;
        font-weight: 600;
        border-radius: 6px;
    }

    .dialer-key small {
        display: block;
        font-size: 11px;
        font-weight: 400;
        line-height: 1;
    }

    .dialer-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .call-status {
        min-height: 22px;
    }

    .rtc-audio-holder video {
        width: 1px;
        height: 1px;
        opacity: 0;
        position: absolute;
        pointer-events: none;
    }
</style>
@endsection

@section('page')
<div class="row">
    <div class="col-xl-12">
        <div class="card-box">
            <h4 class="header-title mt-0 mb-4">Dialer</h4>

            @include('layouts.flash_messages')

            <div class="dialer-wrap">
                <form id="dialer_form" action="{{ route('call.store') }}" method="POST">
                    @csrf

                    <input type="text" id="dialer_number" name="phone_number" class="form-control dialer-display mb-2" placeholder="Enter phone number" autocomplete="off" required>
                    <div id="dialer_message" class="text-center call-status mb-3"></div>
                    <div id="apidaze-audio-container" class="rtc-audio-holder"></div>

                    <div class="dialer-grid mb-3">
                        <button type="button" class="btn btn-light dialer-key" data-value="1">1</button>
                        <button type="button" class="btn btn-light dialer-key" data-value="2">2 <small>ABC</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="3">3 <small>DEF</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="4">4 <small>GHI</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="5">5 <small>JKL</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="6">6 <small>MNO</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="7">7 <small>PQRS</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="8">8 <small>TUV</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="9">9 <small>WXYZ</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="*">*</button>
                        <button type="button" class="btn btn-light dialer-key" data-value="0">0 <small>+</small></button>
                        <button type="button" class="btn btn-light dialer-key" data-value="#">#</button>
                    </div>

                    <div class="dialer-actions">
                        <button type="submit" id="dialer_call" class="btn btn-success btn-lg">
                            <i class="mdi mdi-phone"></i> Call
                        </button>
                        <button type="button" id="dialer_hangup" class="btn btn-danger btn-lg" disabled>
                            <i class="mdi mdi-phone-hangup"></i> Hangup
                        </button>
                        <button type="button" id="dialer_mute" class="btn btn-light btn-lg" disabled>
                            <i class="mdi mdi-microphone-off"></i> Mute
                        </button>
                        <button type="button" id="dialer_clear" class="btn btn-secondary btn-lg">
                            <i class="mdi mdi-backspace"></i> Clear
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_scripts')
<script src="{{ route('call.rtc') }}"></script>
<script>
    $(document).ready(function () {
        var numberInput = $('#dialer_number');
        var messageBox = $('#dialer_message');
        var callButton = $('#dialer_call');
        var hangupButton = $('#dialer_hangup');
        var muteButton = $('#dialer_mute');
        var dialerForm = $('#dialer_form');
        var rtcConfig = @json($rtcConfig);
        var client = null;
        var activeCall = null;
        var isMuted = false;
        var isClientReady = false;
        
        // Connection retry configuration
        var connectionRetry = {
            maxAttempts: 3,
            currentAttempt: 0,
            baseDelay: 2000, // 2 seconds
            maxDelay: 10000, // 10 seconds
            timeoutId: null
        };

        function setMessage(type, message) {
            messageBox
                .removeClass('text-success text-danger text-muted')
                .addClass(type)
                .text(message);
        }

        function setCallingState(state) {
            var isDialing = state === 'dialing';
            var inCall = state === 'ringing' || state === 'answered';

            callButton.prop('disabled', isDialing || inCall || !isClientReady).html(isDialing
                ? '<i class="mdi mdi-phone"></i> Dialing...'
                : '<i class="mdi mdi-phone"></i> Call');
            hangupButton.prop('disabled', !activeCall);
            muteButton.prop('disabled', !activeCall);
            numberInput.prop('disabled', isDialing || inCall);
        }

        function normalizeUsNumber(phoneNumber) {
            var normalized = phoneNumber.replace(/\D/g, '');

            if (normalized.length === 11 && normalized.charAt(0) === '1') {
                normalized = normalized.substring(1);
            }

            return normalized;
        }

        function formatE164UsNumber(phoneNumber) {
            return '+1' + normalizeUsNumber(phoneNumber);
        }

        function validateNumber(phoneNumber) {
            var normalized = normalizeUsNumber(phoneNumber);

            if (!normalized) {
                return 'Please enter a phone number.';
            }

            if (!/^[2-9]\d{2}[2-9]\d{6}$/.test(normalized)) {
                return 'Please enter a valid US phone number.';
            }

            return null;
        }

        function resetCallState(message, type) {
            activeCall = null;
            isMuted = false;
            muteButton.html('<i class="mdi mdi-microphone-off"></i> Mute');
            setCallingState('ready');

            if (message) {
                setMessage(type || 'text-muted', message);
            }
        }

        function buildClientConfig() {
            var config = {
                apiKey: rtcConfig.apiKey,
                debug: true,
                onReady: function () {
                    isClientReady = true;
                    connectionRetry.currentAttempt = 0;
                    setCallingState('ready');
                    setMessage('text-success', 'Dialer ready. Allow microphone access when you place a call.');
                    console.log('[APIdaze] Connection established successfully');
                },
                onDisconnected: function () {
                    isClientReady = false;
                    resetCallState('Dialer disconnected. Attempting to reconnect...', 'text-warning');
                    console.warn('[APIdaze] Connection disconnected, will retry');
                    scheduleRetry();
                },
                onError: function (message) {
                    var fullMessage = message || 'Calling error.';
                    console.error('[APIdaze] Error:', fullMessage);
                    
                    // Distinguish between WebSocket connection errors and call errors
                    if (fullMessage.toLowerCase().includes('websocket')) {
                        setMessage('text-danger', 'Connection failed. ' + fullMessage + ' Retrying...');
                        scheduleRetry();
                    } else {
                        setMessage('text-danger', fullMessage);
                    }
                    
                    if (activeCall) {
                        setCallingState('answered');
                    } else {
                        setCallingState('ready');
                    }
                }
            };

            if (rtcConfig.wsurl) {
                config.wsurl = rtcConfig.wsurl;
                console.log('[APIdaze] WebSocket URL:', rtcConfig.wsurl);
            }

            if (rtcConfig.iceServers && rtcConfig.iceServers.length) {
                config.iceServers = rtcConfig.iceServers;
                console.log('[APIdaze] ICE Servers configured:', rtcConfig.iceServers);
            }

            return config;
        }

        function scheduleRetry() {
            if (connectionRetry.currentAttempt >= connectionRetry.maxAttempts) {
                var msg = 'Unable to connect after ' + connectionRetry.maxAttempts + ' attempts. Please refresh the page.';
                setMessage('text-danger', msg);
                console.error('[APIdaze] Max retry attempts reached:', msg);
                return;
            }

            connectionRetry.currentAttempt++;
            var delay = Math.min(
                connectionRetry.baseDelay * Math.pow(2, connectionRetry.currentAttempt - 1),
                connectionRetry.maxDelay
            );

            console.log('[APIdaze] Scheduling retry attempt', connectionRetry.currentAttempt, 'in', delay, 'ms');
            setMessage('text-muted', 'Reconnecting... (Attempt ' + connectionRetry.currentAttempt + ' of ' + connectionRetry.maxAttempts + ')');

            // Clear any existing timeout
            if (connectionRetry.timeoutId) {
                clearTimeout(connectionRetry.timeoutId);
            }

            connectionRetry.timeoutId = setTimeout(function () {
                initializeClient();
            }, delay);
        }

        function initializeClient() {
            if (!rtcConfig.apiKey) {
                setMessage('text-danger', 'APIdaze API key is not configured.');
                setCallingState('not-ready');
                console.error('[APIdaze] Missing API key in configuration');
                return;
            }

            if (!rtcConfig.wsurl) {
                setMessage('text-danger', 'WebSocket URL is not configured. Check server configuration.');
                setCallingState('not-ready');
                console.error('[APIdaze] Missing WebSocket URL in configuration');
                return;
            }

            if (!window.APIdaze || !window.APIdaze.CLIENT) {
                setMessage('text-danger', 'APIdaze RTC library could not be loaded.');
                setCallingState('not-ready');
                console.error('[APIdaze] APIdaze library not loaded');
                return;
            }

            if (!window.APIdaze.isWebRTCSupported || !window.APIdaze.isWebRTCSupported()) {
                setMessage('text-danger', 'This browser does not support WebRTC calling.');
                setCallingState('not-ready');
                console.error('[APIdaze] Browser does not support WebRTC');
                return;
            }

            // Check network connectivity
            if (!navigator.onLine) {
                setMessage('text-danger', 'No internet connection. Please check your network.');
                setCallingState('not-ready');
                console.error('[APIdaze] No internet connection');
                return;
            }

            setMessage('text-muted', 'Connecting to dialer...');
            setCallingState('not-ready');

            console.log('[APIdaze] Initializing client with API key:', rtcConfig.apiKey.substring(0, 4) + '...');

            try {
                client = new window.APIdaze.CLIENT(buildClientConfig());
                console.log('[APIdaze] Client instance created');
            } catch (error) {
                var errorMsg = error.message || 'Unable to initialize the dialer.';
                console.error('[APIdaze] Client initialization error:', error);
                setMessage('text-danger', errorMsg);
                setCallingState('not-ready');
                scheduleRetry();
            }
        }

        // Handle online/offline events
        $(window).on('online', function () {
            console.log('[APIdaze] Internet connection restored');
            if (!isClientReady && client === null) {
                initializeClient();
            }
        });

        $(window).on('offline', function () {
            console.log('[APIdaze] Internet connection lost');
            if (activeCall) {
                activeCall.hangup();
            }
            isClientReady = false;
            setMessage('text-danger', 'Internet connection lost.');
        });

        $('.dialer-key').on('click', function () {
            numberInput.val(numberInput.val() + $(this).data('value'));
            messageBox.removeClass('text-success text-danger text-muted').text('');
        });

        $('#dialer_clear').on('click', function () {
            numberInput.val('').focus();
            messageBox.removeClass('text-success text-danger text-muted').text('');
        });

        hangupButton.on('click', function () {
            if (activeCall && typeof activeCall.hangup === 'function') {
                activeCall.hangup();
                setMessage('text-muted', 'Ending call...');
            }
        });

        muteButton.on('click', function () {
            if (!activeCall) {
                return;
            }

            if (isMuted) {
                activeCall.startLocalAudio();
                isMuted = false;
                muteButton.html('<i class="mdi mdi-microphone-off"></i> Mute');
                setMessage('text-muted', 'Microphone on.');
            } else {
                activeCall.stopLocalAudio();
                isMuted = true;
                muteButton.html('<i class="mdi mdi-microphone"></i> Unmute');
                setMessage('text-muted', 'Microphone muted.');
            }
        });

        dialerForm.on('submit', function (event) {
            event.preventDefault();

            var phoneNumber = numberInput.val();
            var validationMessage = validateNumber(phoneNumber);

            if (validationMessage) {
                setMessage('text-danger', validationMessage);
                numberInput.focus();
                return;
            }

            // Check internet connection
            if (!navigator.onLine) {
                setMessage('text-danger', 'No internet connection. Please check your network.');
                return;
            }

            if (!client) {
                setMessage('text-danger', 'Dialer not initialized. Please refresh the page.');
                console.error('[APIdaze] Client not initialized');
                return;
            }

            if (!isClientReady) {
                setMessage('text-danger', 'Dialer is still connecting. Please wait...');
                console.warn('[APIdaze] Attempted call before client ready');
                return;
            }

            try {
                setCallingState('dialing');
                setMessage('text-muted', 'Requesting microphone and dialing...');
                console.log('[APIdaze] Initiating call to:', formatE164UsNumber(phoneNumber));

                activeCall = client.call({
                    destination: formatE164UsNumber(phoneNumber),
                    callerId: rtcConfig.callerId,
                    tagId: 'apidaze-audio-container',
                    activateAudio: true
                }, {
                    onRinging: function () {
                        setCallingState('ringing');
                        setMessage('text-muted', 'Ringing...');
                        console.log('[APIdaze] Call ringing');
                    },
                    onAnswer: function () {
                        setCallingState('answered');
                        setMessage('text-success', 'Call connected.');
                        console.log('[APIdaze] Call answered');
                    },
                    onHangup: function () {
                        console.log('[APIdaze] Call hangup');
                        resetCallState('Call ended.', 'text-muted');
                    }
                });
            } catch (error) {
                var errorMsg = error.message || 'Unable to start call.';
                console.error('[APIdaze] Call error:', error);
                resetCallState(errorMsg, 'text-danger');
            }
        });

        // Initialize dialer on page load
        console.log('[APIdaze] Dialer page initialized');
        console.log('[APIdaze] WebSocket URL:', rtcConfig.wsurl || 'Not configured');
        console.log('[APIdaze] API Key configured:', !!rtcConfig.apiKey);
        console.log('[APIdaze] ICE Servers:', rtcConfig.iceServers || 'Using defaults');
        
        initializeClient();
    });
</script>
@endsection
