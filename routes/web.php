<?php
use App\Http\Controllers\ProductResourceController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/controller-test', [ProductController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    $name = 'john';
    $role = 'beginner';
    return view('about',['name' =>$name, 'role'=>$role]);
});
Route::get('/equipment', function () {
     $equipment = [
        [
            'name' => 'Forklift',
            'model' => 'FL-100',
            'manufacturer' => 'Toyota',
            'year' => 2023,
            'price' => 2500,
            'note' => 'Recently serviced',
            'availability' => 'available'
        ],
        [
            'name' => 'Crane',
            'model' => 'CR-200',
            'manufacturer' => 'Liebherr',
            'year' => 2024,
            'price' => 3000,
            'note' => 'Recently maintained',
            'availability' => 'maintenance'
        ],
        [
            'name' => 'Roller',
            'model' => 'RL-300',
            'manufacturer' => 'Caterpillar',
            'year' => 2022,
            'price' => 4000,
            'note' => 'recently added',
            'availability' => 'sold out'
        ]
    ];
    return view('equipmentlist',['equipment' =>$equipment]);
});
Route::get('/enquiry', function () {
    return view('enquiry');
});
Route::post('/enquiry', function (\Illuminate\Http\Request $request) {

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'equipment' => 'required',
        'message' => 'required',
    ], [
    'name.required' => 'Please enter your name.',
    'email.required' => 'Please enter your email address.',
    'email.email' => 'Please enter a valid email address.',
    'equipment.required' => 'Please select the required equipment.',
    'message.required' => 'Please enter your enquiry message.',
]);

    $name = $request->name;
    $email = $request->email;
    $equipment = $request->equipment;
    $message = $request->message;

    return redirect('/enquiry-success')->with('success', 'Your enquiry has been submitted successfully!');
});
Route::get('/enquiry-success', function () {
    return view('enquiry-success');
});
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::resource('product-manager', ProductResourceController::class);