<?php
$menus = [
    ['img' => 'images/1.jpg', 'alt' => 'กาแฟ', 'text' => 'กาแฟ', 'link' => 'project1.html', 'label' => 'เมนูกาแฟ'],
    ['img' => 'images/2.jpg', 'alt' => 'นม', 'text' => 'นม', 'link' => 'project2.html', 'label' => 'เมนูนม'],
    ['img' => 'images/3.jpg', 'alt' => 'น้ำผลไม้', 'text' => 'น้ำผลไม้', 'link' => 'project3.html', 'label' => 'เมนูผลไม้สด'],
];

$foods = [
    ['img' => 'images/4.jpg', 'alt' => 'ข้าว', 'text' => 'ข้าว', 'link' => 'project4.html', 'label' => 'เมนูข้าว'],
    ['img' => 'images/6.jpg', 'alt' => 'ก๋วยเตี๋ยว', 'text' => 'ก๋วยเตี๋ยว', 'link' => 'project5.html', 'label' => 'เมนูก๋วยเตี๋ยว'],
    ['img' => 'images/7.jpg', 'alt' => 'ทานเล่น', 'text' => 'ทานเล่น', 'link' => 'project6.html', 'label' => 'เมนูทานเล่น'],
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สวนของพ่อ cafe' in the garden</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>ยินดีต้อนรับ สวนของพ่อ cafe' in the garden</h1>
    <h2>เปิด 08:00 - 17:00 โทร: 085-838-0710</h2>

    <table>
        <tr>
            <?php foreach($menus as $menu): ?>
                <td>
                    <img src="<?= $menu['img'] ?>" alt="<?= $menu['alt'] ?>">
                    <?= $menu['text'] ?>
                </td>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach($menus as $menu): ?>
                <th><a href="<?= $menu['link'] ?>"><?= $menu['label'] ?></a></th>
            <?php endforeach; ?>
        </tr>
    </table>

    <table>
        <tr>
            <?php foreach($foods as $food): ?>
                <td>
                    <img src="<?= $food['img'] ?>" alt="<?= $food['alt'] ?>">
                    <?= $food['text'] ?>
                </td>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach($foods as $food): ?>
                <th><a href="<?= $food['link'] ?>"><?= $food['label'] ?></a></th>
            <?php endforeach; ?>
        </tr>
    </table>

    <h2>ติดต่อ <a href="https://www.facebook.com/profile.php?id=100071048081734" target="_blank">Facebook</a></h2>
</body>
</html>
