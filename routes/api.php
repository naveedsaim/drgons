<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('incoming/sms',      'SmsController@incoming')->name('incoming.sms');
Route::any('ghl/sms',      'SmsController@incomingGhl')->name('incoming.sms.ghl');
Route::post('/integration/webhook', 'GhlController@webhook')->name('crm.webhook');
Route::post('/api/integration/save-phone', 'GhlController@savePhone')->name('api.crm.save_phone');
Route::post('api/integration/get-phone', 'GhlController@getPhone');
Route::post('fetch/number',      'SmsController@getNumber');
Route::post('integration/crm/workflow-trigger', 'GhlWorkflowWebhookController@receiveTrigger')
    ->name('api.crm.workflow_trigger');
Route::post('integration/crm/relay-inbound', 'GhlWorkflowWebhookController@relayInboundMessage')
    ->name('api.crm.relay_inbound');
Route::any('call/voice',        'CallController@voice')->name('call.voice');
Route::post('v1/calls',         'CallController@apiCall')->name('api.call.store');


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
