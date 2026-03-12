
document.addEventListener('DOMContentLoaded', function() {

    fetch('http://localhost/wordpress/wp-json/wp/v2/proyecto')
        .then( response => response.json() )
        .then( proyectos => {

            const contenedor = document.getElementById('lista-proyectos');

            proyectos.forEach( proyecto => {
                const div = document.createElement('div');
                div.innerHTML = `
                    <h2>${ proyecto.title.rendered }</h2>
                    <p>${ proyecto.acf.descripcion_corta }</p>
                `;
                contenedor.appendChild(div);
            });

        })
        .catch( error => console.error('Error:', error) );

});