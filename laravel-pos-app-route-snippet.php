<?php

// আপনার Laravel প্রজেক্টের routes/web.php বা AuthController / Middleware-এ এই লজিক যুক্ত করতে পারেন:
// POS ইউজার (outlet_manager / cashier) লগইন করলে বা '/' হিট করলে সরাসরি '/pos/terminal' এ রিডাইরেক্ট হবে।

Route::get('/pos-app', function () {
    return redirect()->route('pos.terminal');
})->name('pos.app.entry');