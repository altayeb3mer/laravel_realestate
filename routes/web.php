<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AmenitiesTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Backend\PropertyTypeController;
use App\Http\Controllers\Backend\PropertyController;

use App\Http\Controllers\Agent\AgentPropertyController;



//user front
Route::get('/', [UserController::class, 'index']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [UserController::class, 'userProfile'])->name('user.profile');
    Route::post('/user/profile/store', [UserController::class, 'userProfileStore'])->name('user.profile.store');
    Route::get('/user/logout', [UserController::class, 'userLogout'])->name('user.logout');
    Route::get('/user/change/password', [UserController::class, 'userChangePasswordView'])->name('user.change.password.view');
    Route::post('/user/password/update', [UserController::class, 'userPasswordUpdate'])->name('user.password.update');
});

require __DIR__ . '/auth.php';
Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'adminLogout'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class, 'adminProfile'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::get('/admin/change/password', [AdminController::class, 'changePasswordView'])->name('admin.change.password');
    Route::post('/admin/password/update', [AdminController::class, 'updatePassword'])->name('admin.update.password');


    Route::controller(PropertyTypeController::class)->group(
        function () {
            Route::get('/all/type', 'allType')->name('all.type');
        }
    );
});

Route::get('/agent/login', [AgentController::class, 'AgentLogin'])->name('agent.login');
Route::middleware('auth', 'role:agent')->group(function () {
    Route::get('/agent/dashboard', [AgentController::class, 'agentDashboard'])->name('agent.dashboard');
    Route::get('/agent/logout', [AgentController::class, 'AgentLogout'])->name('agent.logout');
    Route::get('/agent/profile', [AgentController::class, 'AgentProfile'])->name('agent.profile');
    Route::post('/agent/profile/store', [AgentController::class, 'AgentProfileStore'])->name('agent.profile.store');
    Route::get('/agent/change/password', [AgentController::class, 'AgentChangePassword'])->name('agent.change.password');
    Route::post('/agent/update/password', [AgentController::class, 'AgentUpdatePassword'])->name('agent.update.password');
});
Route::post('/agent/register', [AgentController::class, 'AgentRegister'])->name('agent.register');
Route::get('/admin/login', [AdminController::class, 'adminLogin'])->name('admin.login');


Route::middleware('auth', 'role:admin')->group(function () {
    Route::controller(PropertyTypeController::class)->group(
        function () {
            Route::get('/all/type', 'allType')->name('all.type');
            Route::get('/add/type', 'addTypeView')->name('add.type');
            Route::post('/store/type', 'storeType')->name('store.type');
            Route::get('/edit/type/{id}', 'editTypeView')->name('edit.type.view');
            Route::post('/update/type', 'updateType')->name('update.type');
            Route::get('/delete/type/{id}', 'deleteType')->name('delete.type');
        }
    );
}); //another admin middleware
Route::middleware('auth', 'role:admin')->group(function () {
    Route::controller(AmenitiesTypeController::class)->group(
        function () {
            Route::get('/all/amenities', 'allAmenities')->name('all.amenities');
            Route::get('/add/amenities', 'addAmenitiesView')->name('add.amenities');
            Route::post('/store/amenities', 'storeAmenities')->name('store.amenities');
            Route::get('/edit/amenities/{id}', 'editAmenitiesView')->name('edit.amenities.view');
            Route::post('/update/amenities', 'updateAmenities')->name('update.amenities');
            Route::get('/delete/amenities/{id}', 'deleteAmenities')->name('delete.amenities');
        }
    );
}); //another admin middleware

// Property All Route 
Route::controller(PropertyController::class)->group(function () {

    Route::get('/all/property', 'AllProperty')->name('all.property');
    Route::get('/add/property', 'AddPropertyView')->name('add.property');
    Route::post('/store/property', 'StoreProperty')->name('store.property');
    Route::get('/edit/property/{id}', 'EditProperty')->name('edit.property');
    Route::post('/update/property', 'UpdateProperty')->name('update.property');
    Route::post('/update/property/thambnail', 'UpdatePropertyThambnail')->name('update.property.thambnail');
    Route::post('/update/property/multiimage', 'UpdatePropertyMultiimage')->name('update.property.multiimage');
    Route::get('/property/multiimg/delete/{id}', 'PropertyMultiImageDelete')->name('property.multiimg.delete');
    Route::post('/store/new/multiimage', 'StoreNewMultiimage')->name('store.new.multiimage');
    Route::post('/update/property/facilities', 'UpdatePropertyFacilities')->name('update.property.facilities');
    Route::get('/delete/property/{id}', 'DeleteProperty')->name('delete.property');
    Route::get('/details/property/{id}', 'DetailsProperty')->name('details.property');


    Route::post('/inactive/property', 'InactiveProperty')->name('inactive.property');

    Route::post('/active/property', 'ActiveProperty')->name('active.property');
    Route::post('/activeInactive/property/{id}', 'ActiveInActiveProperty')->name('active.inactive.property');
});


// Agent All Route from admin 
Route::controller(AdminController::class)->group(function () {
    Route::get('/all/agent', 'AllAgent')->name('all.agent');
    Route::get('/add/agent', 'AddAgent')->name('add.agent');
    Route::post('/store/agent', 'StoreAgent')->name('store.agent');
    Route::get('/edit/agent/{id}', 'EditAgent')->name('edit.agent');
    Route::post('/update/agent', 'UpdateAgent')->name('update.agent');
    Route::get('/delete/agent/{id}', 'DeleteAgent')->name('delete.agent');
    Route::get('/changeStatus', 'changeStatus');
});



/// Agent Group Middleware 
Route::middleware(['auth', 'role:agent'])->group(function () {

    // Agent All Property  
    Route::controller(AgentPropertyController::class)->group(function () {

        Route::get('/agent/all/property', 'AgentAllProperty')->name('agent.all.property');
        Route::get('/agent/add/property', 'AgentAddProperty')->name('agent.add.property');

        Route::post('/agent/store/property', 'AgentStoreProperty')->name('agent.store.property');


        Route::get('/agent/edit/property/{id}', 'AgentEditProperty')->name('agent.edit.property');

        Route::post('/agent/update/property', 'AgentUpdateProperty')->name('agent.update.property');

        Route::post('/agent/update/property/thambnail', 'AgentUpdatePropertyThambnail')->name('agent.update.property.thambnail');

        Route::post('/agent/update/property/multiimage', 'AgentUpdatePropertyMultiimage')->name('agent.update.property.multiimage');

        Route::get('/agent/property/multiimg/delete/{id}', 'AgentPropertyMultiimgDelete')->name('agent.property.multiimg.delete');
        Route::post('/agent/store/new/multiimage', 'AgentStoreNewMultiimage')->name('agent.store.new.multiimage');

        Route::post('/agent/update/property/facilities', 'AgentUpdatePropertyFacilities')->name('agent.update.property.facilities');
              Route::get('/agent/details/property/{id}', 'AgentDetailsProperty')->name('agent.details.property'); 

      Route::get('/agent/delete/property/{id}', 'AgentDeleteProperty')->name('agent.delete.property'); 
    });
}); // End Group Agent Middleware
