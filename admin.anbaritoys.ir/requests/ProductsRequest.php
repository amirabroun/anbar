<?php
// ستون‌های int(11) — مقدار خارج از بازه در حالت strict به PDOException می‌رسد
function validateProductIntFields()
{
    foreach (['price' => 'قیمت', 'stock' => 'موجودی', 'price_discounted' => 'قیمت با تخفیف'] as $int_field => $int_label) {
        $int_val = $_POST[$int_field] ?? '';
        if ($int_val !== '' && (!is_numeric($int_val) || (int)$int_val < 0 || (int)$int_val > 2147483647)) {
            responseJson([
                'text' => 'مقدار «' . $int_label . '» نامعتبر است.',
                'type' => 'error',
                'status' => 400,
                'error' => true,
            ]);
        }
    }
}

$tracking_code=PREFIX_TRACKING_CODE['product'].generateRandomNumber();
if (isset($_POST['action']) && $_POST['action']==='create_product' && PRODUCT_WRITE_LOCK){
    responseJson([
        'text' => 'ثبت محصول جدید به حداکثر رسیده است.',
        'type' => 'error',
        'status' => 403,
        'error' => true,
    ]);
}

if (isset($_POST['action']) && $_POST['action']=== 'create_product'){
    $validation=validator([
        'title'=>'required|persian_chars',
        'english_title'=>'required|english_chars',
        'price'=>'numeric',
        'stock'=>'numeric',
    ]);
    if ($validation['status']){

        validateProductIntFields();

        if ($_POST['category_id'] > 1){
            $_category_id = (int)$_POST['category_id'];
        }else{
            $_category_id = 37;
        }

        if ($_POST['brand_id'] > 1){
            $_brand_id = (int)$_POST['brand_id'];
        }else{
            $_brand_id = 33;
        }

        if ($_POST['price_discounted'] >= 0){
            $price_discounted = (int)$_POST['price_discounted'];
        }else{
            $price_discounted = 0;
        }
    
        // varchar(500) — رشتهٔ بلندتر در حالت strict به PDOException می‌رسد
        $_POST['MiniDescription'] = mb_substr($_POST['MiniDescription'] ?? '', 0, 500);
        $_POST['label'] = mb_substr($_POST['label'] ?? '', 0, 500);
        $create_product=createProduct($_POST['title'],$_POST['english_title'],$_POST['price'], $price_discounted ,$_POST['stock'],$_category_id, $_brand_id ,$_POST['review'],$_POST['description'],$tracking_code,$_POST['MiniDescription'],$_POST['label']);
        if ($create_product){
             $_SESSION['insertCategory'] = 'yes';
            global $cn;
            $lastId = $cn->lastInsertId();
            responseJson([
                'text' => 'افزودن محصول با موفقیت انجام شد',
                'type' => 'success',
                'status' => 200,
                'id' => $lastId,
            ]);
        }
        else 
                responseJson([
                    'text' => 'افزودن محصول با موفقیت انجام نشد',
                    'type' => 'error',
                    'status' => 400,
                    'error' => true,
                ]);
            }

}

if (isset($_POST['action'])&& $_POST['action']=== 'update_product' && PRODUCT_WRITE_LOCK){
    $lock_msg = 'ویرایش محصول در حال حاضر غیرفعال است. جهت فعال‌سازی با پشتیبانی تماس بگیرید.';
    if (isAjaxRequest()){
        responseJson([
            'text' => $lock_msg,
            'type' => 'error',
            'status' => 403,
            'error' => true,
        ]);
    }
    setMessage('عملیات ناموفق', $lock_msg, 'error');
}

if (isset($_POST['action'])&& $_POST['action']=== 'update_product' && !PRODUCT_WRITE_LOCK){
    $validation=validator([
        'title'=>'required|persian_chars',
        'review'=>'required',
        'description'=>'required',
        'english_title'=>'required|english_chars',
        'price'=>'numeric',
        // قیمت با تخفیف اختیاری است — خالی یعنی بدون تخفیف
        'stock'=>'numeric',
    ]);
    if ($validation['status']){
        validateProductIntFields();
        if ($_POST['category_id'] === 'انتخاب کنید...'){
            $_category_id = 37;
        }else{
             $_category_id = $_POST['category_id'];
        }

        if ($_POST['brand_id'] === 'انتخاب کنید...'){
            $_brand_id = 33;
        }else{
             $_brand_id = $_POST['brand_id'];
        }

        $product_id = (int)($_GET['products_id'] ?? 0);
        if ($product_id < 1){
            responseJson([
                'title' => 'عملیات نا موفق',
                'text' => 'شناسه محصول نامعتبر است',
                'type' => 'error',
                'status' => 400,
                'error' => true,
            ]);
        }
        // varchar(500) — رشتهٔ بلندتر در حالت strict به PDOException می‌رسد
        $price_discounted = (int)($_POST['price_discounted'] ?? 0);
        $_POST['MiniDescription'] = mb_substr($_POST['MiniDescription'] ?? '', 0, 500);
        $_POST['label'] = mb_substr($_POST['label'] ?? '', 0, 500);
        $update_product=updateProduct($_POST['title'],$_POST['english_title'],$_POST['price'],$price_discounted,$_POST['stock'],$_POST['status'], $_brand_id ,$_POST['description'],$_POST['review'], $_category_id ,$product_id,$_POST['MiniDescription'],$_POST['label']);
        if ($update_product){
            $res = ['title' => 'عملیات موفق', 'text' => 'ویرایش محصول با موفقیت انجام شد', 'type' => 'success', 'status' => 200];
        }else{
            $res = ['title' => 'عملیات نا موفق', 'text' => 'ویرایش محصول با موفقیت انجام نشد', 'type' => 'error', 'status' => 400, 'error' => true];
        }
        if (isAjaxRequest()){
            responseJson($res);
        }
        setMessage($res['title'], $res['text'], $res['type']);

    }

}


if (isset($_GET['action']) && $_GET['action'] === 'change_status_products') {
    $update_status_product = updateStatusProduct($_GET['old_status_product'], $_GET['products_id']);

    if ($update_status_product) {
        responseJson([
            'text' => 'ویرایش وضعیت با موفقیت انجام شد',
            'type' => 'success',
            'status' => 200,
        ]);
    } else
        responseJson([
            'text' => 'ویرایش وضعیت با موفقیت انجام نشد',
            'type' => 'warning',
            'status' => 400,
            'error' => true,
        ]);
    back();
}


if (isset($_GET['action']) && $_GET['action'] === 'change_Suggested_products') {
    $update_status_product = updateSuggestedProduct($_GET['old_Suggested_product'], $_GET['products_id']);

    if ($update_status_product) {
        responseJson([
            'text' => 'ویرایش وضعیت با موفقیت انجام شد',
            'type' => 'success',
            'status' => 200,
        ]);
    } else
        responseJson([
            'text' => 'ویرایش وضعیت با موفقیت انجام نشد',
            'type' => 'warning',
            'status' => 400,
            'error' => true,
        ]);
    back();
}



if (isset($_GET['action']) && $_GET['action'] === 'delete_product') {
    $delete_product = deleteProduct($_GET['products_id']);
    if ($delete_product) {
        responseJson([
            'status' => 200,
            'title' => 'عملیات موفق',
            'text' => 'حذف محصول با موفقیت انجام شد',
            'type' => 'success',
        ]);
    }
    responseJson([
        'status' => 400,
        'title' => 'عملیات نا موفق',
        'text' => 'حذف محصول با موفقیت انجام نشد',
        'type' => 'error',
    ]);
}
if (pageName()=='update_products'){
    $product=selectproduct($_GET['products_id']);



}


    if (isset($_SESSION['insertCategory'])){
        setMessage('عملیات موفق', 'افزودن محصول با موفقیت انجام شد برای تکمیل محصول و نمایش آن دسته بندی های این کالا را اضافه کنید', 'warning');
        unset($_SESSION['insertCategory']);
    }
if (isset($_POST['action']) && $_POST['action']==='createCategoryToProducts'){
    $sort=1;
    $LastPhoto=getLastCategoryProduct($_POST['product_id']);
    if ($LastPhoto){
        $sort = $LastPhoto['sort']+1;
    }
    $getLastCategoryProduct2  = getLastCategoryProduct2((int)$_POST['product_id'],(int)$_POST['category_id']);
    if (!$getLastCategoryProduct2){

        $CategoryCreate=createCategoryProduct2((int)$_POST['category_id'],(int)$_POST['product_id'],$sort);
        if ($CategoryCreate){
            responseJson([
                'status'=>200,
                'text' => 'درج با موفقیت انجام شد',
                'type' =>'success' ,
            ]);
        }
    }else{
        responseJson([
            'status'=>400,
            'text' => 'این دسته بندی از قبل موجود است',
            'type' =>'error' ,
        ]);}
}
