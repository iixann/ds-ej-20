
    <h1>Registrar Productos</h1>
    <form action="<?= BASE_URL ?>/productos/guardar" method="POST">
        <label for="id">Id:</label>
        <input type="number" name="id" required><br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label for="descripcion">Descripcion:</label>
        <input type="text" name="descripcion" required><br>

        <label for="precio">Precio:</label>
        <input type="number" name="precio" required><br>

        <label for="stock">Stock:</label>
        <input type="number" name="stock" required><br>

        <label for="categoria">Categoria:</label>
        <input type="text" name="categoria" required><br>

        <button type="submit">Registrar</button>
    </form>
