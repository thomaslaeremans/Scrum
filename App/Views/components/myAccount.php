<?php include_once 'App/Views/components/head.php'; ?>

<div class="max-w-7xl mx-auto mt-8 flex gap-6">

    <!-- Left sidebar -->
   <aside class="w-64 p-1">

    <!-- Gegevens -->
    <button 
        class="tab-btn flex items-center gap-3 w-full text-left text-sm  px-2 py-2 mb-1 rounded-lg hover:bg-gray-100"
        data-tab="gegevens">

        <span class="active-indicator w-1 h-6 mr-2 rounded bg-transparent border-l-blue-500"></span>
        <i class="fas fa-user text-gray-500"></i>
        <span class="tab-label text-gray-700 pl-1">Persoonlijke gegevens</span>
    </button>

    <!-- Bestellingen -->
    <button 
        class="tab-btn flex items-center gap-3 w-full text-left text-sm px-2 py-2 mb-1 rounded-lg hover:bg-gray-100"
        data-tab="bestellingen">

        <span class="active-indicator w-1 h-6 mr-2 rounded bg-blue-600"></span>
        <i class="fas fa-box text-gray-500"></i>
        <span class="tab-label text-gray-700 pl-1">Mijn Bestellingen</span>
    </button>

</aside>

    <!-- Right content -->
    <main id="tab-content" class="flex-1">

          <!-- Gegevens (visible) -->
        <div id="panel-gegevens" class="tab-panel">
            <?php include 'App/Views/components/accountInfo.php'; ?>
        </div>

        <!--  Bestellingen (hidden) -->
        <div id="panel-bestellingen" class="tab-panel hidden">
            <?php include 'App/Views/components/orderHistory.php'; ?>
        </div>

      

    </main>
</div>

<script src="public/js/accountTabs.js"></script>

