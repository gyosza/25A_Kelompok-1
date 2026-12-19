<?php // Bagian bawah halaman karyawan dan pelanggan: penutup HTML dan JavaScript untuk pop-up. ?>
</section></main>
<script>
function om(id){document.getElementById(id).showModal()}
function fill(id,btn){var d=JSON.parse(btn.dataset.j),m=document.getElementById(id);
for(var k in d){var f=m.querySelector('[name="'+k+'"]');if(f){if(f.type==='checkbox')f.checked=d[k]==1;else f.value=d[k];}
m.querySelectorAll('[data-f="'+k+'"]').forEach(function(x){x.textContent=d[k]});}
m.showModal()}
</script></body></html>
