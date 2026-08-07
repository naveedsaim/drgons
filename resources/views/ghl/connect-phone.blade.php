<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect Phone</title>
    <!-- Tailwind CSS via CDN for simplicity -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Crypto JS for decryption -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-center text-gray-800">Connect Phone</h2>
        </div>

        <div class="p-6 space-y-4">
            <!-- Status Messages -->
            <div id="loading-message"
                class="text-center text-amber-600 bg-amber-50 p-3 rounded-md border border-amber-200 text-sm">
                Waiting for data...
            </div>

            <!-- Main Form -->
            <div id="form-container" class="hidden space-y-4">
                <div class="space-y-2">
                    <label for="phone-number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input id="phone-number" type="text" placeholder="Enter your Phone Number"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm p-2 border">
                </div>

                <div id="status-message" class="hidden p-3 rounded-md text-sm font-medium border"></div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <button id="save-btn" disabled
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline disabled:opacity-50 disabled:cursor-not-allowed">
                Save Configuration
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ssoKey = "{{ env('CRM_SSO_KEY') }}";
            let locationId = null;
            const saveBtn = document.getElementById('save-btn');
            const formContainer = document.getElementById('form-container');
            const loadingMessage = document.getElementById('loading-message');
            const phoneNumberInput = document.getElementById('phone-number');

            function showStatus(text, type) {
                const div = document.getElementById('status-message');
                // Reset classes
                div.className = 'hidden p-3 rounded-md text-sm font-medium border';

                if (type === 'success') {
                    div.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
                } else {
                    div.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
                }
                div.innerText = text;
                div.classList.remove('hidden');
            }

            // Message Handling - mimic checkSSO
            window.parent.postMessage({ message: 'REQUEST_USER_DATA' }, '*');

            window.addEventListener('message', async ({ data }) => {
                if (data.message === 'REQUEST_USER_DATA_RESPONSE') {
                    try {
                        // Decrypt using CryptoJS
                        const bytes = CryptoJS.AES.decrypt(data.payload, ssoKey);
                        const originalText = bytes.toString(CryptoJS.enc.Utf8);

                        if (!originalText) {
                            console.error("Decryption failed or empty payload");
                            return;
                        }

                        const ssoData = JSON.parse(originalText);
                        console.log("ssodata", ssoData)

                        if (ssoData && ssoData.activeLocation) {
                            locationId = ssoData.activeLocation;

                            console.log("locationId", locationId);

                            // Update UI
                            loadingMessage.classList.add('hidden');
                            formContainer.classList.remove('hidden');
                            saveBtn.disabled = false;

                            // Fetch existing phone if it exists
                            try {
                                const response = await fetch("/api/fetch/number", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json"
                                    },
                                    body: JSON.stringify({ locationId: locationId })
                                });
                                const result = await response.json();
                                if (result.phone) {
                                    phoneNumberInput.value = result.phone;
                                }
                            } catch (e) {
                                console.error("Error fetching existing phone", e);
                            }
                        } else {
                            showStatus("Missing Location ID in data.", "error");
                        }
                    } catch (e) {
                        console.error("Decryption Error", e);
                        showStatus("Error decrypting data. Check console.", "error");
                    }
                }
            });

            // Form Submission
            saveBtn.addEventListener('click', async () => {
                const phone = phoneNumberInput.value;

                if (!locationId) {
                    showStatus("Missing Location ID.", "error");
                    return;
                }
                if (!phone) {
                    showStatus("Please enter a phone number.", "error");
                    return;
                }

                saveBtn.disabled = true;
                const originalText = saveBtn.innerText;
                saveBtn.innerText = "Saving...";
                showStatus("", "");
                document.getElementById('status-message').classList.add('hidden');

                try {
                    const response = await fetch("{{ route('api.crm.save_phone') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            phone: phone,
                            locationId: locationId
                        })
                    });

                    const result = await response.json();

                    if (result.status === 'success') {
                        showStatus("Phone saved successfully!", "success");
                    } else {
                        showStatus(result.message || "Failed to save.", "error");
                    }
                } catch (error) {
                    console.error(error);
                    showStatus("An unexpected error occurred.", "error");
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerText = originalText;
                }
            });
        });
    </script>
</body>

</html>