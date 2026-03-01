<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\loginController;
use App\Http\Controllers\api\universityController;
use App\Http\Controllers\api\documentController;
use App\Http\Controllers\api\examController;
use App\Http\Controllers\api\homeController;
use App\Http\Controllers\api\attachFileController;
use App\Http\Controllers\api\selectUniversityController;
use App\Http\Controllers\api\profileController;
use App\Http\Controllers\api\settingsController;
use App\Http\Controllers\api\personalController;
use App\Http\Controllers\api\agencyController;
use App\Http\Controllers\api\educationController;
use App\Http\Controllers\api\sliderController;
use App\Http\Controllers\api\navbarController;
use App\Http\Controllers\api\setupController;
use App\Http\Controllers\api\cardSectionController;
use App\Http\Controllers\api\postController;
use App\Http\Controllers\api\satisfiedController;
use App\Http\Controllers\api\newsLetterController;
use App\Http\Controllers\api\contactController;


/*
    Student, Agency Registration
*/

 Route::post("studentRegister", [loginController::class, "student_registration"]);
 Route::post("regAgency", [loginController::class, "agency_registration"]);    
 Route::post("adminregister", [loginController::class, "admin_registration"]);

/*
    Login
*/

Route::post("login", [loginController::class, "user_login"]);



/*Some Public routes */

Route::controller(navbarController::class)->group(function(){
    Route::get("getNavbar", "index");
});

Route::controller(setupController::class)->group(function(){
    Route::get("getSetup", "index");
});

Route::controller(cardSectionController::class)->group(function(){
    Route::get("getCardSection", "index");
});

Route::controller(postController::class)->group(function(){
    Route::get("getPost", "index");
});

Route::controller(satisfiedController::class)->group(function(){
    Route::get("getSatisfied", "index");
});

Route::controller(sliderController::class)->group(function(){
        Route::get("getSlider", "index");
});

Route::controller(newsLetterController::class)->group(function(){
        Route::post("insertNewsLetter", "insert");
});

Route::controller(contactController::class)->group(function(){
        Route::post("insertContact", "insert");
});



Route::group(['middleware' => ['auth:sanctum']], function(){

    Route::controller(universityController::class)->group(function(){
        Route::get("getUniversity", "index");
    });

    Route::controller(documentController::class)->group(function(){
        Route::get("getDocument", "index");
    });

    Route::controller(examController::class)->group(function(){
        Route::get("getExam", "index");
    });

    Route::controller(homeController::class)->group(function(){
            Route::get("passYears", "passingYears");
            Route::get("user", "users");
    });

    Route::controller(attachFileController::class)->group(function(){
            Route::get("getAttach", "index");
            Route::post("insertAttach", "insert");
            Route::put("updateAttach", "update");
            Route::delete("deleteAttach", "delete");
    });    

    Route::controller(selectUniversityController::class)->group(function(){
            Route::get("getSlVersity", "index");
            Route::post("insertSlVersity", "insert");
            Route::put("updateSlVersity", "update");
            Route::delete("deleteSlVersity", "delete");
    });    

    Route::controller(profileController::class)->group(function(){
        Route::post("updateProfile", "profileUpdate");
        Route::put("changePassword", "passwordChange");
        Route::get("logout", "user_logout");
    });

    Route::controller(educationController::class)->group(function(){
        Route::get("getEducation", "index");
    });

});

Route::controller(settingsController::class)->group(function(){
    Route::get("settings", "site_settings");
});



Route::group(['middleware' => ['auth:sanctum','verified','admin'], 'prefix' => "admin"], function(){

        Route::controller(universityController::class)->group(function(){
            Route::post("insertUniversity", "insert");
            Route::post("updateUniversity", "update");
            Route::delete("deleteUniversity", "delete");
        });


        Route::controller(setupController::class)->group(function(){
            Route::post("createSetup", "insert");
        });

        Route::controller(documentController::class)->group(function(){
            Route::post("insertDocument", "insert");
            Route::put("updateDocument", "update");
            Route::delete("deleteDocument", "delete");
        });

        Route::controller(satisfiedController::class)->group(function(){
            Route::post("insertSatisfied", "insert");
            Route::post("updateSatisfied", "update");
            Route::delete("deleteSatisfied", "delete");
        });        

        Route::controller(cardSectionController::class)->group(function(){
            Route::post("insertCardSection", "insert");
            Route::post("updateCardSection", "update");
            Route::delete("deleteCardSection", "delete");
        });
        
        Route::controller(examController::class)->group(function(){
            Route::post("insertExam", "insert");
            Route::put("updateExam", "update");
            Route::delete("deleteExam", "delete");
        });        

        Route::controller(sliderController::class)->group(function(){
            Route::post("insertSlider", "insert");
            Route::post("updateSlider", "update");
            Route::delete("deleteSlider", "delete");
        });

        Route::controller(postController::class)->group(function(){
            Route::post("insertPost", "insert");
            Route::post("updatePost", "update");
            Route::delete("deletePost", "delete");
        });

        Route::controller(navbarController::class)->group(function(){
            Route::get("allNavbar", "all");
            Route::post("insertNavbar", "insert");
            Route::put("updateNavbar", "update");
            Route::delete("deleteNavbar", "delete");
        });

        Route::controller(homeController::class)->group(function(){
                Route::get("userlist", "user_list");
                // Route::post("userStatus", "userStatus");
                Route::get("user_specific", "user_specific");
                Route::get("userstatus", "user_status");
        });

        Route::controller(settingsController::class)->group(function(){
            Route::post("createSettings", "insert");
        });

        Route::controller(newsLetterController::class)->group(function(){
                Route::get("getNewsLetter", "index");
                Route::delete("deleteNewsLetter", "delete");
        }); 

        Route::controller(contactController::class)->group(function(){
                Route::get("getContact", "index");
                Route::delete("deleteContact", "delete");
        });

});



Route::group(['middleware' => ['auth:sanctum','verified','student'], 'prefix' => "student"], function(){
    
    Route::controller(personalController::class)->group(function(){
        Route::get("getPersonal", "index");
        Route::post("createPersonal", "insert");
    });

    Route::controller(educationController::class)->group(function(){
        Route::post("insertEducation", "insert");
        Route::put("updateEducation", "update");
        Route::delete("deleteEducation", "delete");
    });

});

Route::group(['middleware' => ['auth:sanctum','verified','agency'], 'prefix' => "agency"], function(){

    Route::controller(agencyController::class)->group(function(){
        Route::get("getAgency", "index");
        Route::post("createAgency", "insert");
    });
    
});







