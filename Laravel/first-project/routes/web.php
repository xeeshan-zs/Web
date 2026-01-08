<?php

use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');});


/*--------------------------------------------
BASIC ROUTING :  
first method to use routes:
---------------------------------------------*/
 

Route::get('/post', function () {
return view('post');
});


    //2nd method to use routes in which we can also use html in routes
    
    //Route::get('/post', function () {
       
//return "<h1> Post Page </h1>";
    //});


/*-----------------------------
third method to use route 
---------------------------------*/
//Route:: view('/post','post');







/*sub routing
Route::get('/post/firstpost', function () {
    return view('firstpost');
}); */

/*Laravael Routing Paramerts
Route::get('/post/{id}', function (string $id) {
    return "<h1> Post ID: ".$id."</h1>";
});*/



/*WITHOUT USER*/
/*Route::get('/post/{id?}', function (string $id = null) {
    if($id){
        return "<h1> Post ID: ".$id."</h1>";   

    } else{
        return "<h1> No Id Found </h1>";
    }
});*/

//getting multiple parameters

/*Route::get('/post/{id?}/comment/{commentid?}', 
function (string $id = null, string $comment = null) {
    if($id){
        return "<h1> Post ID: ".$id."</h1><h2>".$comment."<?h2>";   

    } else{
        return "<h1> No Id Found </h1>";
    }

    
});*/


/* Laravel Route Contraint: in which we restrict the user that he/ she can only add numeric or alpha value 

Route::get('/post/{id}/', function (string $id = null,){
    if($id){
        return "<h1> Post ID: ".$id."</h1>";   

    } else{
        return "<h1> No Id Found </h1>";
    }

    
})->whereAlpha('id'); 
//whereNumber('id'); */


