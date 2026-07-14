document.addEventListener('DOMContentLoaded', function () {
    const formLogin = document.getElementById('form-login');
    const formGestor = document.getElementById('form-gestor');

    if (formLogin) {
        formLogin.addEventListener('submit', function (event) {
            const email = document.getElementById('login-email')?.value.trim();
            const password = document.getElementById('login-pass')?.value || '';

            if (!email || !password) {
                event.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Usuario y contraseña no pueden estar vacíos.'
                });
                return;
            } 

            const emailParts = email.split('@');
            if (emailParts.length !== 2 || emailParts[0].length < 3 || !emailParts[1].includes('.')) {
                event.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El correo electrónico debe tener un formato válido y contener un @ con dominio.'
                });
                return;
            }

            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%]).{8,}$/;
            if (!passwordRegex.test(password)) {
                event.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un carácter especial.'
                });
                return;
            }
        });
    }

    if (formGestor) {
        formGestor.addEventListener('submit', function (event) {
            event.preventDefault();

            const rut = document.getElementById('rut')?.value.trim();
            const nombre = document.getElementById('nombre')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const password = document.getElementById('password')?.value || '';
            const telefono = document.getElementById('telefono')?.value.trim();
            const certificadoInput = document.getElementById('certificado');
            const certificadoFile = certificadoInput?.files?.[0];

            const rutRegex = /^\d{1,2}\.\d{3}\.\d{3}-[\dKk]$/;
            const emailRegex = /^[^\s@]{3,}@[^^\s@]+\.[^^\s@]+$/;
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%])[A-Za-z\d!@#$%]{8,}$/;

            if (!rut || !nombre || !email || !password || !telefono || !certificadoFile) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Todos los campos son obligatorios.'
                });
                return;
            }

            if (!rutRegex.test(rut)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato inválido',
                    text: 'El formato del RUT no es válido. Use XX.XXX.XXX-X.'
                });
                return;
            }

            if (!emailRegex.test(email)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El correo electrónico debe tener un formato válido y contener un @ con dominio.'
                });
                return;
            }

            if (!passwordRegex.test(password)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un carácter especial.'
                });
                return;
            }

            if (!/^[0-9]{9}$/.test(telefono)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Teléfono inválido',
                    text: 'El teléfono debe tener 9 dígitos numéricos.'
                });
                return;
            }

            if (!certificadoFile.name.toLowerCase().endsWith('.pdf')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Archivo inválido',
                    text: 'El certificado debe ser un archivo PDF.'
                });
                return;
            }

            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'El formulario es válido. Enviando registro al servidor...'
            }).then(function () {
                formGestor.submit();
            });
        });
    }

    const formPropiedad = document.getElementById('form-propiedad');
    const precioClp = document.getElementById('precio-clp');
    const precioUf = document.getElementById('precio-uf');

    if (precioClp && precioUf) {
        precioClp.addEventListener('input', function () {
            const clpValue = Number(precioClp.value);
            if (!isNaN(clpValue)) {
                precioUf.value = (clpValue / 38000).toFixed(2);
            } else {
                precioUf.value = '';
            }
        });
    }

    if (formPropiedad) {
        formPropiedad.addEventListener('submit', function (event) {
            event.preventDefault();

            const tipoPropiedad = document.getElementById('tipo-propiedad')?.value.trim();
            const fotos = document.getElementById('fotos');
            const descripcion = document.getElementById('descripcion')?.value.trim();
            const banos = Number(document.getElementById('banos')?.value);
            const dormitorios = Number(document.getElementById('dormitorios')?.value);
            const areaTerreno = Number(document.getElementById('area-terreno')?.value);
            const areaConstruida = Number(document.getElementById('area-construida')?.value);
            const precioClpValue = Number(document.getElementById('precio-clp')?.value);
            const fechaPublicacion = document.getElementById('fecha-publicacion')?.value;
            const solicitarVisita = document.getElementById('solicitar-visita')?.value.trim();
            const bodega = Number(document.getElementById('bodega')?.value);
            const estacionamiento = Number(document.getElementById('estacionamiento')?.value);
            const logia = Number(document.getElementById('logia')?.value);
            const cocina = Number(document.getElementById('cocina')?.value);
            const antejardin = Number(document.getElementById('antejardin')?.value);
            const patio = Number(document.getElementById('patio')?.value);
            const piscina = Number(document.getElementById('piscina')?.value);
            const fotosCount = fotos?.files?.length || 0;

            if (!tipoPropiedad || !descripcion || !fechaPublicacion || !solicitarVisita || fotosCount === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben estar completos.'
                });
                return;
            }

            if (fotosCount > 10) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Solo se permiten entre 1 y 10 fotografías.'
                });
                return;
            }

            const numericFields = [
                { value: banos, name: 'Baños' },
                { value: dormitorios, name: 'Dormitorios' },
                { value: areaTerreno, name: 'Área terreno' },
                { value: areaConstruida, name: 'Área construida' },
                { value: precioClpValue, name: 'Precio CLP' },
                { value: bodega, name: 'Bodega' },
                { value: estacionamiento, name: 'Estacionamiento' },
                { value: logia, name: 'Logia' },
                { value: cocina, name: 'Cocina' },
                { value: antejardin, name: 'Ante jardín' },
                { value: patio, name: 'Patio' },
                { value: piscina, name: 'Piscina' }
            ];

            for (const field of numericFields) {
                if (isNaN(field.value) || field.value < 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: `${field.name} no puede ser menor a cero.`
                    });
                    return;
                }
            }

            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Propiedad registrada correctamente en el mantenedor.'
            }).then(function () {
                formPropiedad.reset();
                precioUf.value = '';
            });
        });
    }

    const btnAjaxSearch = document.getElementById('btn-ajax-search');
    const ajaxResults = document.getElementById('ajax-results');
    const searchProvincia = document.getElementById('search-provincia');
    const searchComuna = document.getElementById('search-comuna');
    const searchSector = document.getElementById('search-sector');

    if (btnAjaxSearch && ajaxResults) {
        btnAjaxSearch.addEventListener('click', function () {
            fetch('data/propiedades.json')
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('No se pudo cargar el archivo de propiedades.');
                    }
                    return response.json();
                })
                .then(function (propiedades) {
                    const provinciaQuery = searchProvincia?.value.trim().toLowerCase() || '';
                    const comunaQuery = searchComuna?.value.trim().toLowerCase() || '';
                    const sectorQuery = searchSector?.value.trim().toLowerCase() || '';

                    const resultados = propiedades.filter(function (item) {
                        const provinciaMatch = provinciaQuery === '' || item.provincia.toLowerCase().includes(provinciaQuery);
                        const comunaMatch = comunaQuery === '' || item.comuna.toLowerCase().includes(comunaQuery);
                        const sectorMatch = sectorQuery === '' || item.sector.toLowerCase().includes(sectorQuery);
                        return provinciaMatch && comunaMatch && sectorMatch;
                    });

                    ajaxResults.innerHTML = '';

                    if (!resultados.length) {
                        ajaxResults.innerHTML = '<p>No se encontraron propiedades.</p>';
                        return;
                    }

                    resultados.forEach(function (propiedad, index) {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'crud-btn crud-btn-edit';
                        button.textContent = `Seleccionar: ${propiedad.tipo} en ${propiedad.comuna}`;
                        button.style.marginBottom = '10px';
                        button.style.display = 'block';
                        button.addEventListener('click', function () {
                            if (!formPropiedad) {
                                return;
                            }

                            document.getElementById('tipo-propiedad').value = propiedad.tipo;
                            document.getElementById('descripcion').value = propiedad.descripcion;
                            document.getElementById('banos').value = propiedad.banos;
                            document.getElementById('dormitorios').value = propiedad.dormitorios;
                            document.getElementById('area-terreno').value = propiedad.area_terreno;
                            document.getElementById('area-construida').value = propiedad.area_construida;
                            document.getElementById('precio-clp').value = propiedad.precio_clp;
                            document.getElementById('search-sector').value = propiedad.sector;
                            document.getElementById('search-comuna').value = propiedad.comuna;
                            document.getElementById('search-provincia').value = propiedad.provincia;

                            precioClp.dispatchEvent(new Event('input'));
                        });
                        ajaxResults.appendChild(button);
                    });
                })
                .catch(function (error) {
                    ajaxResults.innerHTML = `<p style="color:red;">Error: ${error.message}</p>`;
                });
        });
    }
});

