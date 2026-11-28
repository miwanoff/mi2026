<?php # Фотоальбом із можливістю завантаження.
header( 'Content-Type: text/html; charset=utf-8' );
$imgDir = "images"; // каталог для зберігання зображень
if (isset ($_REQUEST ['doUpload'])) {// Перевіряємо, чи натиснута кнопка додавання фотографії, 
 if(!file_exists($imgDir))
 	mkdir ( $imgDir, 0777 ); // створюємо каталог, якщо його ще немає

 $data = $_FILES ['file'];
 $tmp = $data ['tmp_name'];

 if (file_exists ($tmp)) {// Перевіряємо, чи отримано файл,
 	$info = getimagesize ( $_FILES ['file'] ['tmp_name'] );//Функція поверне розмір зображення, тип файлу, height, width, а також тип вмісту HTTP
 	// Перевіряємо, чи є файл зображенням,
 	if (preg_match ('{image/(.*)}is', $info['mime'], $p )) {
 		// Імʼя беремо рівним поточному часу в секундах, а
 		// розширення — як частину MIME-типу після "image/".
 		$name = "$imgDir/" . time () . "." . $p [1];
 		// Додаємо файл у каталог із фотографіями.
 		move_uploaded_file ( $tmp, $name );
 	} else {
 		echo "<h2>Спроба додати файл неприпустимого формату!</h2>";
 	}
 } else {
 		echo "<h2>Помилка завантаження #{$data['error']}!</h2>";
 	}
 }
 // Зчитуємо фотоальбом у масив.
 $photos = array ();
 foreach ( glob ( "$imgDir/*" ) as $path ) {
 $sz = getimagesize ( $path ); // розмір
 $tm = filemtime ( $path ); // час додавання
 // Вставляємо зображення в масив $photos.
 $photos [$tm] = array (
 	'time' => $tm, // час додавання
 	'name' => basename ( $path ), // імʼя файлу
 	'url' => $path, // його URI
 	'w' => $sz [0], // ширина зображення
 	'h' => $sz [1], // його висота
 	'wh' => $sz [3] );// "width=xxx height=yyy"
 }
 // Ключі масиву $photos — час у секундах, коли була додана
 // та чи інша фотографія. Сортуємо масив: найновіші
 // фотографії розташовуємо ближче до його початку.
 krsort ( $photos );
 // Сторінка:
 ?>

<body>
    <form action="<?php echo $_SERVER['SCRIPT_NAME']?>" method="POST" enctype="multipart/form-data">
        <input type="file" name="file"><br>
        <input type="submit" name="doUpload" value="завантажити нову фотографію">
        <hr>
    </form>
    <?php foreach($photos as $n=>$img) {?>
    <p>
        <img src="<?php echo $img['url'] ?>" <?php echo $img['wh']?>
            alt="Додана <?php echo date("d.m.Y H:i:s", $img['time'])?>" />
        <?php }?>
</body>