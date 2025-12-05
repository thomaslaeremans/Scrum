document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.tab;

        // Hide all panels
        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.add('hidden');
        });

        // Show selected panel
        document.getElementById("panel-" + target).classList.remove('hidden');

        // Update active tab button
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove("active-tab"));
        btn.classList.add("active-tab");
    });
});
