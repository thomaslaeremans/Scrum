<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<div class="bg-red-200">
    <div class="bg-red-200 py-2 block mt-5">
        Content hier
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 p-5">
        <?php if (!empty($productList)): ?>
            <?php foreach ($productList as $product): ?>
                <?php require_once 'App/Views/components/productCard.php' ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Er zijn momenteel geen producten beschikbaar.</p>
        <?php endif; ?>
    </div>

    <a class="button-primary bg-red-200 border-blue-200 hover:bg-blue-200 "></a>
</div>