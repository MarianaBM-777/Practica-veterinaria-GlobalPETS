<?php
session_start();
include '../Config/conexionbd.php';
?>

<style>
/* Solo estilos específicos para esta página */
.contact-container {
    display: flex;
    gap: 30px;
    justify-content: center;
    align-items: flex-start;
    margin-top: 40px;
}

.form-contacto {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 600px;
    width: 100%;
}
.form-contacto h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    text-align: center;
}
.form-control {
    margin-bottom: 15px;
}
.form-control label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
.form-control input,
.form-control textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
}
.btn-submit {
    background: linear-gradient(to right, #32cd32, #00bfff);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
}

.info-contacto {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 600px;
    width: 100%;
}
.info-contacto h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    text-align: center;
}
.info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 15px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 8px;
    transition: background 0.3s;
}
.info-item:hover {
    background: #e8f5e8; /* Sombreado verde al pasar el mouse */
}
.info-icon {
    width: 40px;
    height: 40px;
    background: #8bc34a;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
}
.info-text {
    flex: 1;
}
.info-text strong {
    display: block;
    color: #1b5e20;
    margin-bottom: 5px;
}
</style>

<div class="contact-container">
    <!-- Formulario de contacto -->
    <div class="form-contacto">
        <h2>Envíanos un mensaje</h2>
        <form action="procesar_contacto.php" method="POST">
            <div class="form-control">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-control">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-control">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" required>
            </div>
            <div class="form-control">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" required></textarea>
            </div>
            <button type="submit" class="btn-submit">Enviar Mensaje</button>
        </form>
    </div>

    <!-- Información de contacto -->
    <div class="info-contacto">
        <h2>📍 Información de contacto</h2>
        <div class="info-item">
            <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
            <div class="info-text">
                <strong>WhatsApp</strong>
                <p>+57 300 123 4567</p>
            </div>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-phone"></i></div>
            <div class="info-text">
                <strong>Teléfono</strong>
                <p>+57 300 123 4567</p>
            </div>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <div class="info-text">
                <strong>Correo electrónico</strong>
                <p>info@globalpets.com</p>
            </div>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="info-text">
                <strong>Dirección</strong>
                <p>Calle 12 #34-56, Cali, Colombia</p>
            </div>
        </div>
    </div>
</div>