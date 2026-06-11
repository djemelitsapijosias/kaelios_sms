<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Session.php';
?>
  </main><!-- /page-content -->
</div><!-- /main-wrapper -->
</div><!-- /app-shell -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
<?php
$succes = Session::flashGet('succes');
$erreur = Session::flashGet('erreur');
if ($succes): ?>
Swal.fire({ icon:'success', title:'Succès', text:<?= json_encode($succes) ?>, timer:3000, showConfirmButton:false, toast:true, position:'top-end' });
<?php endif; if ($erreur): ?>
Swal.fire({ icon:'error', title:'Erreur', text:<?= json_encode($erreur) ?> });
<?php endif; ?>

document.querySelectorAll('.btn-supprimer').forEach(btn => {
  btn.addEventListener('click', function(e){
    e.preventDefault();
    const url = this.href || this.dataset.url;
    Swal.fire({
      title:'Confirmer la suppression ?',
      text:'Cette action est irréversible.',
      icon:'warning',
      showCancelButton:true,
      confirmButtonColor:'#dc2626',
      cancelButtonColor:'#64748b',
      confirmButtonText:'Supprimer',
      cancelButtonText:'Annuler'
    }).then(r => { if(r.isConfirmed) window.location.href = url; });
  });
});

const searchInput = document.getElementById('tableSearch');
if (searchInput) {
  searchInput.addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('table tbody tr').forEach(tr => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}
</script>
</body>
</html>
