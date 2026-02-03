<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto • Rider Shop</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/index.css">
    <style>
        /* Estilos básicos para el formulario */
        .contact-form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .submit-btn {
            background-color: #5cb85c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        #producto-select-container {
            display: none;
            /* Oculto por defecto */
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-container">
            <img src="../img/rideshop.jpg" alt="Rider Shop Logoa">
            <h1>Rider Shop</h1>
        </div>
        <div class="top-right-nav">
            <a href="../login/index.php">login</a>
            <a href="../login/erregistroa.php">registrate</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="../index.php"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../produktuak_erakutsi.php"><i class="fas fa-th-large"></i> Productos</a></li>
            <li><a href="../kategoriak_erakutsi.php"><i class="fas fa-tags"></i> Categorías</a></li>
            <li><a href="../pedidos/pedidos.php"><i class="fas fa-box-open"></i> Pedidos</a></li>
            <li><a href="../saskia/index.php"><i class="fas fa-shopping-cart"></i> Carrito</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-envelope"></i> Contactar</a></li>
        </ul>
    </nav>
    <main>
        <div class="contact-form-container">
            <h2><i class="fas fa-paper-plane"></i> Contacta con Nosotros</h2>

            
            <div id="ajax-feedback" style="margin-bottom: 15px; font-weight: bold; display: none;"></div>

            <?php
            
            if (!empty($mezua)): ?>
                <p class="error-message"><?= htmlspecialchars($mezua); ?></p>
            <?php endif; ?>

            <form action="index.php" method="POST" id="contactForm">

                <div class="form-group">
                    <label for="izena">Nombre (*)</label>
                    <input type="text" id="izena" name="izena" value="<?= htmlspecialchars($izena ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="abizenak">Apellidos (*)</label>
                    <input type="text" id="abizenak" name="abizenak" value="<?= htmlspecialchars($abizenak ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email (*)</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telf">Teléfono (Opcional)</label>
                    <input type="tel" id="telf" name="telf" pattern="[0-9]{9}" maxlength="9"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" title="Introduzca 9 números"
                        value="<?= htmlspecialchars($telf ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="id_kategoria">Tema relacionado con una Categoría (Opcional)</label>
                    <select id="id_kategoria" name="id_kategoria" onchange="mostrarProductos()">
                        <option value="0">-- Selecciona una Categoría --</option>
                        <?php
                        
                        if (is_array($kategoriak)):
                            foreach ($kategoriak as $k): ?>
                                <option value="<?= $k->getId(); ?>" <?= ((int) $k->getId() === (int) $id_kategoria_selektatua) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($k->getIzena()); ?>
                                </option>
                            <?php endforeach;
                        endif;
                        ?>
                    </select>
                </div>

                <div class="form-group" id="producto-select-container">
                    <label for="id_produktua">Tema relacionado con un Producto (Opcional)</label>
                    <select id="id_produktua" name="id_produktua">
                        <option value="0">-- Selecciona un Producto --</option>
                        <?php
                        
                        if (is_array($produktuak)):
                            foreach ($produktuak as $p):
                                ?>
                                <option value="<?= $p->getId(); ?>" data-kategoria-id="<?= $p->getKategoriaId(); ?>"
                                    <?= ((int) $p->getId() === (int) $id_produktua_selektatua) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($p->getNombre()); ?>
                                </option>
                            <?php endforeach;
                        endif;
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="mezua_testua">Tu Mensaje (*)</label>
                    <textarea id="mezua_testua" name="mezua_testua" rows="6"
                        required><?= htmlspecialchars($mezua_testua ?? ''); ?></textarea>
                </div>

                <button type="submit" name="gorde" class="submit-btn">Enviar Mensaje</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Rider Shop. Lea Artibai Ikastetxea. Eskubide guztiak erreserbatuta.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            // Inicializa la visibilidad de los productos al cargar la página 
            mostrarProductos();
        });

        function mostrarProductos() {
            const categoriaSelect = document.getElementById('id_kategoria');
            const productoContainer = document.getElementById('producto-select-container');
            const productoSelect = document.getElementById('id_produktua');
            const selectedCategoryId = categoriaSelect.value;

            if (selectedCategoryId && selectedCategoryId !== '0') {
                productoContainer.style.display = 'block';

                let foundSelectedProduct = false;
                Array.from(productoSelect.options).forEach(option => {
                    // Mantener la opción por defecto visible
                    if (option.value === '0') {
                        option.style.display = 'block';
                        return;
                    }

                    const kategoriaId = option.getAttribute('data-kategoria-id');

                    if (kategoriaId === selectedCategoryId) {
                        option.style.display = 'block';
                        if (option.selected) {
                            foundSelectedProduct = true;
                        }
                    } else {
                        option.style.display = 'none';
                        // Deseleccionar si está oculto
                        if (option.selected) {
                            option.selected = false;
                        }
                    }
                });

                // Si el producto seleccionado ya no es visible, forzamos la deselección
                if (!foundSelectedProduct && productoSelect.value !== '0') {
                    productoSelect.value = '0';
                }

            } else {
                productoContainer.style.display = 'none';
                productoSelect.value = '0'; // Resetear la selección de producto
            }
        }

        // --- AJAX FORM SUBMISSION ---
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Evitar recarga de página

            const feedback = document.getElementById('ajax-feedback');
            const form = this;
            const formData = new FormData(this);
            // Añadimos el nombre del botón submit porque FormData a veces no lo incluye al interceptar el evento
            formData.append('gorde', '1');

            fetch('index.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Importante para que PHP detecte AJAX
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                feedback.style.display = 'block';
                if (data.success) {
                    // Ocultar el formulario
                    form.style.display = 'none';

                    // Mostrar mensaje de éxito y datos introducidos
                    let htmlContent = `
                        <div style="text-align: center; color: green; margin-bottom: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 3em;"></i>
                            <h3>${data.message}</h3>
                        </div>
                        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #eee; color: #333;">
                            <h4>Bidalitako datuak:</h4>
                            <p><strong>Izena:</strong> ${formData.get('izena')}</p>
                            <p><strong>Abizenak:</strong> ${formData.get('abizenak')}</p>
                            <p><strong>Email:</strong> ${formData.get('email')}</p>
                            ${formData.get('telf') ? `<p><strong>Telefonoa:</strong> ${formData.get('telf')}</p>` : ''}
                            <p><strong>Mezua:</strong><br>${formData.get('mezua_testua')}</p>
                        </div>
                        <div style="text-align: center; margin-top: 20px;">
                            <button onclick="location.reload()" class="submit-btn">Beste mezu bat bidali</button>
                        </div>`;
                    
                    feedback.innerHTML = htmlContent;
                } else {
                    feedback.style.color = 'red';
                    feedback.innerText = data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    </script>
</body>

</html>