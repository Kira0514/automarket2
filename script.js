function eliminarFavorito(id) {
    if(confirm("¿Quitar este auto de tu colección?")) {
        fetch('eliminar_favorito.php?id=' + id)
        .then(res => res.text())
        .then(data => {
            if(data.trim() === "success") {
                const card = document.getElementById('auto-' + id);
                card.style.transition = "0.5s";
                card.style.opacity = "0";
                card.style.transform = "scale(0.8)";
                setTimeout(() => {
                    card.remove();
                    if(document.querySelectorAll('.card').length === 0) {
                        location.reload();
                    }
                }, 500);
            } else {
                alert("Error al intentar eliminar.");
            }
        });
    }
}