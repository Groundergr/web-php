<?php include 'contenidos/header.php'; ?>

<main>
    <h2>Contacto</h2>
    <form>
		<label>Nombre:</label><br>
        <input type="text" name="nombre"><br>
        <label>Email:</label><br>
        <input type="email" name="email"><br>
        <label>Mensaje:</label><br>
        <textarea name="mensaje"></textarea><br>
        <input type="submit" value="Enviar">
    </form>
</main>

<?php include 'contenidos/sidebar.php'; ?>
<?php include 'contenidos/footer.php'; ?>
