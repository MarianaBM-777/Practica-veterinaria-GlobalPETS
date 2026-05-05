<!-- barra_busqueda.php -->
<div class="search-bar">
    <form action="buscar.php" method="GET" style="display: flex; width: 100%;">
        <input 
            type="text" 
            name="q" 
            placeholder="¿Qué deseas buscar?..." 
            style="flex-grow: 1; padding: 8px 15px; border-radius: 25px; border: none; outline: none; font-size: 1rem;"
            required
        >
        <button type="submit" style="background: none; border: none; cursor: pointer; font-size: 1.2rem; color: #333; margin-left: 10px;">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>