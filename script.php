<script src="../template/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../template/dist/assets/js/bootstrap.bundle.min.js"></script>

<script src="../template/dist/assets/vendors/apexcharts/apexcharts.js"></script>
<script src="../template/dist/assets/js/pages/dashboard.js"></script>

<script src="../template/dist/assets/js/main.js"></script>

<script src="../template/dist/assets/vendors/simple-datatables/simple-datatables.js"></script>
<script>
    // Simple Datatable
    let table1 = document.querySelector('#table1');
    let dataTable = new simpleDatatables.DataTable(table1);
</script>

<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const closeBtn = document.getElementById('closeSidebar');

if(toggleBtn){
  toggleBtn.addEventListener('click', e => {
    e.preventDefault();
    sidebar.classList.toggle('hidden');
  });
}
if(closeBtn){
  closeBtn.addEventListener('click', e => {
    e.preventDefault();
    sidebar.classList.add('hidden');
  });
}

</script>
<script>
    document.getElementById('toggleSidebar').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('hidden');
    });
</script>

