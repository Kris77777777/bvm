<?php

Route::resource('/customers', 'CustomersController')->middleware('userpermission:0');
