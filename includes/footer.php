    </div>
    <footer class="bm-footer">
        BookManager · Proyecto Final · Programación IV
    </footer>
</div>

<script>
const boton = document.getElementById('menuButton');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');

function cerrarMenu() {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
    boton.setAttribute('aria-expanded', 'false');
}
boton.addEventListener('click', function() {
    const abierto = sidebar.classList.toggle('open');
    overlay.classList.toggle('open', abierto);
    boton.setAttribute('aria-expanded', String(abierto));
});
overlay.addEventListener('click', cerrarMenu);
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarMenu();
});
</script>
</body>
</html>