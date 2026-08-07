<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Providers\RouteServiceProvider;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();
Route::get('/logout', function(){
    Auth::logout();
    return Redirect::to('login');
 });

Route::get('/home',function(){
    return redirect('admin/home');
});

Route::middleware( ['admin' ] )->prefix('admin')->namespace('Admin')->group( function () {
    

    Route::get('/home', 'HomeController@index')->name('admin.home');

    /**
     * Settings All Routes
     */
    Route::get('/profile',          'ProfileController@edit')->name('admin.profile');
    Route::post('/profile/update',  'ProfileController@update')->name('admin.profile.update');

    /**
     * Settings All Routes
    */
    Route::get('/setting',          'SettingController@edit')->name('admin.setting');
    Route::post('/setting/update',  'SettingController@update')->name('admin.setting.update');

    /**
     * Users All Routes
    */
    Route::get('/user/index',           'UserController@index')->name('user.index');
    Route::get('/user/create',          'UserController@create')->name('user.create');
    Route::post('/user/store',          'UserController@store')->name('user.store');
    Route::get('/user/edit/{id}',       'UserController@edit')->name('user.edit');
    Route::post('/user/update/{id}',    'UserController@update')->name('user.update');
    Route::get('/user/delete/{id}',     'UserController@destroy')->name('user.delete');
    Route::any('ajax/show-from-numbers','UserController@fromNumberGroups')->name('ajax.get.number');

    Route::get('user/{id}/login',       'UserController@login')->name('user.login');

});


/**
 * All routes for User area
 */

Route::middleware( ['user' ] )->prefix('user')->group( function () {
    Route::get('/home', 'HomeController@index')->name('user.home');
	Route::get('/logs', 'HomeController@logs')->name('user.log');
 /**
     * Settings All Routes
     */
    Route::get('/profile',          'ProfileController@edit')->name('profile');
    Route::post('/profile/update',  'ProfileController@update')->name('profile.update');

    /**
     * Settings All Routes
     */
    Route::get('/setting',          'SettingController@edit')->name('setting');
    Route::post('/setting/update',  'SettingController@update')->name('setting.update');

 

    /**
     * Groups All Routes
     */
    Route::get('/schedule/index',       'ScheduleController@index')->name('schedule.index');
    Route::get('/schedule/create',      'ScheduleController@create')->name('schedule.create');
    Route::post('/schedule/store',      'ScheduleController@store')->name('schedule.store');
    Route::get('/schedule/show/{id}',   'ScheduleController@show')->name('schedule.show');
    Route::get('/schedule/edit/{id}',   'ScheduleController@edit')->name('schedule.edit');
    Route::post('/schedule/update/{id}','ScheduleController@update')->name('schedule.update');
    Route::get('/schedule/delete/{id}', 'ScheduleController@destroy')->name('schedule.delete');


    /**
     * Contact All Routes
     */
    Route::get('/contact/index',       'ContactController@index')->name('contact.index');
    Route::get('/contact/create',      'ContactController@create')->name('contact.create');
    Route::get('/contact/upload',      'ContactController@upload')->name('contact.upload');
    Route::post('/contact/upload/store','ContactController@importCsv')->name('contact.upload.store');
    Route::post('/contact/store',      'ContactController@store')->name('contact.store');
    Route::get('/contact/edit/{id}',   'ContactController@edit')->name('contact.edit');
    Route::post('/contact/update/{id}','ContactController@update')->name('contact.update');
    Route::get('/contact/delete/{id}', 'ContactController@destroy')->name('contact.delete');

   
    /**
     * Template All Routes
    */
    Route::get('/template/index',       'TemplateController@index')->name('template.index');
    Route::get('/template/create',      'TemplateController@create')->name('template.create');
    Route::post('/template/store',      'TemplateController@store')->name('template.store');
    Route::get('/template/edit/{id}',   'TemplateController@edit')->name('template.edit');
    Route::post('/template/update/{id}','TemplateController@update')->name('template.update');
    Route::get('/template/delete/{id}', 'TemplateController@destroy')->name('template.delete');

	/**
     * Template All Routes
    */
    Route::get('/responder/index',       'ResponderController@index')->name('responder.index');
    Route::get('/responder/create',      'ResponderController@create')->name('responder.create');
    Route::post('/responder/store',      'ResponderController@store')->name('responder.store');
    Route::get('/responder/edit/{id}',   'ResponderController@edit')->name('responder.edit');
    Route::post('/responder/update/{id}','ResponderController@update')->name('responder.update');
    Route::get('/responder/delete/{id}', 'ResponderController@destroy')->name('responder.delete');
	
    /**
     * fax All Routes
    */
    Route::get('/fax/index/{type?}',       'FaxController@index')->name('fax.index');
    Route::get('/fax/create',      'FaxController@create')->name('fax.create');
    Route::post('/fax/store',      'FaxController@store')->name('fax.store');
    Route::get('/fax/edit/{id}',   'FaxController@edit')->name('fax.edit');
    Route::post('/fax/update/{id}','FaxController@update')->name('fax.update');
    Route::get('/fax/delete/{id}', 'FaxController@destroy')->name('fax.delete');



    /**
     * Conversation All Routes
    */
    Route::get('chat',             'ConversationController@index')->name('user.chat');
    Route::get('chat/{id}',        'ConversationController@index')->name('user.chat.open');
    Route::post('chat/store',      'ConversationController@store')->name('user.chat.store');
    Route::get('chat/delete',      'ConversationController@destroy')->name('user.chat.delete');
    Route::get('load/messages',    'ConversationController@showMessageAjax')->name('ajax.load.message');



    /**
     * Groups All Routes
     */
    Route::get('/group/index',       'GroupController@index')->name('group.index');
    Route::get('/group/create',      'GroupController@create')->name('group.create');
    Route::post('/group/store',      'GroupController@store')->name('group.store');
    Route::get('/group/show/{id}',   'GroupController@show')->name('group.show');
    Route::get('/group/edit/{id}',   'GroupController@edit')->name('group.edit');
    Route::post('/group/update/{id}','GroupController@update')->name('group.update');
    Route::get('/group/delete/{id}', 'GroupController@destroy')->name('group.delete');



    /**
     * Campaign All Routes
    */
    Route::get('/campaign/index',       'CampaignController@index')->name('campaign.index');
    Route::get('/campaign/message/logs','CampaignController@message_logs')->name('campaign.message.logs');
    Route::get('/campaign/create',      'CampaignController@create')->name('campaign.create');
    Route::get('/campaign/show/{id}',   'CampaignController@show')->name('campaign.show');
    Route::post('/campaign/store',      'CampaignController@store')->name('campaign.store');
    Route::get('/campaign/edit/{id}',   'CampaignController@edit')->name('campaign.edit');
    Route::post('/campaign/update/{id}','CampaignController@update')->name('campaign.update');
    Route::get('/campaign/delete/{id}', 'CampaignController@destroy')->name('campaign.delete');


    /**
      * Time Setting All Routes
    */
    
    Route::get('/time/setting',          'TimeSettingController@edit')->name('time');
    Route::post('/time/setting/update',  'TimeSettingController@update')->name('time.update');

});

Route::get('/mail',             'MailController@index')->name('mail');
Route::get('/opt',             'OptoutController@index')->name('opt.index');
Route::get('/optin',             'OptoutController@create')->name('optin');
Route::post('/optout',             'OptoutController@store')->name('optout');
Route::any('/inbound/message',  'ConversationController@inboundMessage')->name('inbound.message');
Route::any('schedule/sms',      'SmsController@index')->name('schedule.sms');
Route::any('incoming/sms',      'SmsController@incoming')->name('incoming.sms');
Route::any('incoming/fax',      'FaxController@incoming')->name('incoming.fax');
// Route::any('delete',        'SmsController@destroy')->name('delete');

/**
 * cmd All Routes
 */
Route::get('/cmd', function () {
    // Artisan::Call('config:cache');
     Artisan::Call('migrate');
    // Artisan::Call('serve');
    // Artisan::Call('migrate:fresh');
    // Artisan::Call('clear-compiled ');
    // Artisan::Call('migrate:rollback --step=1');
    // Artisan::Call('route:list');
    // Artisan::Call('route:clear');
    // Artisan::Call('cache:clear');
    // Artisan::Call('make:middleware Admin');
    // Artisan::Call('make:controller',['name'=>'ResponderController','-r'=>true]);
    // Artisan::Call('make:model',['name'=>'Responder','-m'=>true]);
    // Artisan::Call('make:migration',['name'=>'password_resets']);
    echo "<pre> ads";
    echo Artisan::Output();
});


Route::get('/seed', function () {
    echo "<pre>";
    \App\User::where('id', '>=', 1)->delete();
    $admin = \App\User::firstOrCreate(
        ['id' => 0],
        [
            'id'        => 0,
            'name'      => 'admin',
            'type'      => 'admin',
            'email'     => 'admin@admin.com',
            'password'  => bcrypt('12345678'),
        ]
    );
    $admin->update([
        'email'     => 'admin@admin.com',
        'type'      => 'admin',
        'password'  => bcrypt('12345678')
    ]);
    return $admin;
 });

/**
 * Route to view logs directly form borowser
 */
Route::get('log/{cmd?}',function($cmd=null){
	$file = storage_path ('logs/laravel-'.date('Y-m-d').'.log');
	switch($cmd){
		case 'd':
			if(file_exists($file))
				file_put_contents($file,'');
			else
				return "Log File not Found";
		default:
            if (!file_exists($file)){
                return "Log file not found";
            }
		break;
	}
	echo "<pre>";
	echo file_get_contents($file);
});

/**
 * CRM Integration Routes
 */
Route::get('/integration/oauth/callback', 'GhlController@callback')->name('crm.callback');
Route::post('/integration/webhook', 'GhlController@webhook')->name('crm.webhook');

Route::post('/integration/save-phone', 'GhlController@savePhone')->name('crm.save_phone');
Route::get('/integration/connect-phone', function () {
    return view('ghl.connect-phone');
})->name('crm.connect_phone');


Route::get('/cmd/sync-apidaze', function () {
    abort_unless(app()->environment('local'), 404);

    Artisan::call('apidaze:sync-script');

    return response('<pre>' . e(Artisan::output()) . '</pre>');
});
Route::any('call/voice',        'CallController@voice')->name('call.voice');

/**
     * Call Dialer Route
    */
Route::get('/call/dialer',      'CallController@index')->name('call.dialer');
Route::post('/call/dialer',     'CallController@store')->name('call.store');
Route::get('/call/rtc.js',      'CallController@rtc')->name('call.rtc');
