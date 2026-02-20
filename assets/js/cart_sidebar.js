document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('cart-toggle');
    const sidebar = document.getElementById('cart-sidebar');
    const overlay = document.getElementById('cart-overlay');
    const closeBtn = document.getElementById('close-cart');
    
    // Función para abrir sidebar
    function openSidebar() {
        sidebar.classList.add('open');
        if (overlay) overlay.classList.add('open');
    }
    
    // Función para cerrar sidebar
    function closeSidebar() {
        sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('open');
    }
    
    // Evento para abrir con el botón del carrito
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            openSidebar();
        });
    }
    
    // Evento para cerrar con el botón X
    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }
    
    // Evento para cerrar con el overlay
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }
    
    // Cerrar con tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });
});

// Función global para añadir al carrito
function addToCart(varianteId, cantidad) {
    fetch('api/cart_add.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'variante_id=' + varianteId + '&cantidad=' + cantidad
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            // Actualizar el contador del carrito
            updateCartCount();
            // Recargar el sidebar
            loadCartSidebar();
            // Abrir el sidebar
            document.getElementById('cart-sidebar').classList.add('open');
            document.getElementById('cart-overlay').classList.add('open');
        }
    });
}

// Función para eliminar del carrito
function removeFromCart(varianteId) {
    fetch('api/cart_remove.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'variante_id=' + varianteId
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            updateCartCount();
            loadCartSidebar();
        }
    });
}

// Función para actualizar el contador
function updateCartCount() {
    fetch('api/cart_count.php')
        .then(response => response.json())
        .then(data => {
            const counter = document.getElementById('cart-count');
            if (counter) counter.textContent = data.count;
        });
}

// Función para recargar el sidebar
function loadCartSidebar() {
    fetch('api/cart_sidebar_content.php')
        .then(response => response.text())
        .then(html => {
            const sidebarItems = document.querySelector('.cart-sidebar-items');
            const sidebarFooter = document.querySelector('.cart-sidebar-footer');
            if (sidebarItems && sidebarFooter) {
                // Extraer items y footer del HTML recibido
                const temp = document.createElement('div');
                temp.innerHTML = html;
                sidebarItems.innerHTML = temp.querySelector('.cart-sidebar-items').innerHTML;
                sidebarFooter.innerHTML = temp.querySelector('.cart-sidebar-footer').innerHTML;
            }
        });
}