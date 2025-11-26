<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<div class="bg-red-200">
    <div class="bg-red-200 py-2 block mt-5">
        Content hier
        <?php require_once 'App/Views/components/productCard.php' ?>
    </div>

    <a class="button-primary bg-red-200 border-blue-200 hover:bg-blue-200 "></a>
</div>