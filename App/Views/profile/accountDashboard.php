<?php include_once 'App/Views/components/head.php'; ?> 
<?php require_once 'App/Views/components/navigatie.php'; ?>

<div class="max-w-7xl mx-auto mt-6 px-4 grid grid-cols-1 md:grid-cols-[220px_minmax(0,1fr)] gap-6">


    <!-- LEFT NAVIGATION -->
    <aside class="space-y-2 w-64 ">
        <button class="tab-btn active-tab w-64 text-left text-sm text-gray-500 px-3 py-2" data-tab="gegevens">
            <i class="fas fa-user"></i> Persoonlijke gegevens
        </button>

        <button class="tab-btn w-full text-left text-sm text-gray-500 px-3 py-2" data-tab="bestellingen">
            <i class="fas fa-box"></i> Mijn bestellingen
        </button>
    </aside>

    <!-- RIGHT SIDE CONTENT -->
    <section class="relative mb-4">

        <div id="panel-gegevens" class="tab-panel">
            <?php include 'App/Views/profile/personalInformation.php'; ?>
        </div>

        <div id="panel-bestellingen" class="tab-panel hidden">
            <?php include 'App/Views/profile/orderHistory.php'; ?>
        </div>

    </section>

</div>


<script src="public/js/personalTabs.js"></script>
