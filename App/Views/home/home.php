<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once 'App/Views/components/head.php'; ?>
    <title><?= $title; ?></title>
</head>

<body>
    <nav>
        <ul>
            <?php require_once 'App/Views/components/navBarItems.php'; ?>
        </ul>
    </nav>
    <h1 class="text-3xl font-bold underline text-light-blue"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-blue"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-peach"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-light-peach"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-light-yellow"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-dark-yellow"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-green"> Hello world! </h1>
    <h1 class="text-3xl font-bold underline text-light-green"> Hello world! </h1>
    <!-- Grid layout -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-12 gap-6">
            <!-- Filters sectie -->
            <aside class="hidden lg:block lg:col-span-3 shadow-md">
                <?php require_once 'App/Views/components/filterSidebar.php'; ?>
            </aside>

            <!-- Product kaartjes sectie -->
            <section class="col-span-12 md:col-span-9 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                placeholder kaartjes
            </section>
        </div>
    </div>



</body>

</html>