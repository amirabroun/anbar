<?php

if (!isset($_FILES['photo_product']) || !isset($_POST['product_id'])){

}
else {
    $photo_suffix=pathinfo($_FILES['photo_product']['name'],PATHINFO_EXTENSION);
    if (!allowImageExt($photo_suffix)) {
        http_response_code(400);
        responseJson(['message' => 'فرمت عکس مجاز نیست — فقط jpg، png، webp، gif، jfif']);
    }
    $photo_name=PREFIX_IMAGE_CODE['product'].generateRandomString().".$photo_suffix";
    $src= '/images/products/';
    $photoCreate=createPhoto($photo_name,$src,$photo_suffix);
    if ($photoCreate){
        $sort=1;
        $LastPhoto=getLastPhotoProduct($_POST['product_id']);
        if ($LastPhoto){
            $sort = $LastPhoto['sort']+1;
        }
        createPhotoProduct($photoCreate,$_POST['product_id'],$sort);
        // مسیر مطلق از __DIR__ — CWD در php-fpm پوشهٔ اسکریپت است و '../photos.anbaritoys.ir/' نسبی به مقصد نمی‌رسد
        $full_path_image = dirname(__DIR__, 2) . '/photos.anbaritoys.ir' . $src . $photo_name;

        if (move_uploaded_file($_FILES['photo_product']['tmp_name'],$full_path_image)){
            responseJson([
                'message' => 'عکس با موفقیت ذخیره شد.',
            ]);
        }
        http_response_code(500);
        responseJson([
            'message' => 'ذخیره عکس با خطا مواجه شد.',
        ]);
    }
    http_response_code(500);
    responseJson([
        'message' => 'خطای داخلی داده است.',
    ]);
}




if (!isset($_FILES['photo_category']) || !isset($_POST['product_id'])) {

} else {
    $photo_suffix = pathinfo($_FILES['photo_category']['name'], PATHINFO_EXTENSION);
    if (!allowImageExt($photo_suffix)) {
        http_response_code(400);
        responseJson(['message' => 'فرمت عکس مجاز نیست — فقط jpg، png، webp، gif، jfif']);
    }
    $photo_name = PREFIX_IMAGE_CODE['product'] . generateRandomString() . ".$photo_suffix";
    $src = '/images/category/';
    $photoCreate = createPhoto($photo_name, $src, $photo_suffix);
    if ($photoCreate) {
        $sort = 1;
        $LastPhoto = getLastPhotoProduct($_POST['product_id']);
        if ($LastPhoto) {
            $sort = $LastPhoto['sort'] + 1;
        }
        createPhotoProduct($photoCreate, $_POST['product_id'], $sort);
        // مسیر مطلق از __DIR__ — CWD در php-fpm پوشهٔ اسکریپت است و '../photos.anbaritoys.ir/' نسبی به مقصد نمی‌رسد
        $full_path_image = dirname(__DIR__, 2) . '/photos.anbaritoys.ir' . $src . $photo_name;
        if (move_uploaded_file($_FILES['photo_category']['tmp_name'], $full_path_image)) {
            responseJson([
                'message' => 'عکس با موفقیت ذخیره شد.',
            ]);
        }
        http_response_code(500);
        responseJson([
            'message' => 'ذخیره عکس با خطا مواجه شد.',
        ]);
    }
    http_response_code(500);
    responseJson([
        'message' => 'خطای داخلی داده است.',
    ]);
}