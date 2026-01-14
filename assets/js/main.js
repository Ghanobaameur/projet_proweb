// تحديد عناصر السلة
var Cart = document.querySelector('.Cart');
var countItems = document.querySelector('.count_items');
var priceCartHead = document.querySelector('.price_cart_head');
var itemsInCart = document.querySelector('.items_in_Cart');

// فتح وإغلاق السلة
function open_Cart() {
    Cart.classList.add("active");
}

function close_Cart() {
    Cart.classList.remove("active");
}

// تحديث واجهة السلة
function updateCartUI(data) {
    if (countItems) countItems.textContent = data.totalItems;
    if (priceCartHead) priceCartHead.textContent = data.totalPrice;

    // تحديث محتوى السلة الجانبية
    if (itemsInCart) {
        if (data.items && data.items.length > 0) {
            itemsInCart.innerHTML = '';
            data.items.forEach(item => {
                const div = document.createElement('div');
                div.classList.add('item_Cart');
                
                const imageSrc = item.image 
                    ? `admin/uploads/${item.image}` 
                    : 'assets/img/no-image.png';
                
                div.innerHTML = `
                    <img src="${imageSrc}" alt="${item.name}">
                    <h4>${item.name} × ${item.qty}</h4>
                    <div class="Delete_item" onclick="removeItem(${item.id})">
                        <i class="fa-solid fa-trash"></i>
                    </div>
                `;
                itemsInCart.appendChild(div);
            });
        } else {
            itemsInCart.innerHTML = '<p>سلة التسوق فارغة</p>';
        }
    }

    // تحديث عدد العناصر في أعلى السلة
    const cartCountSpan = document.querySelector('.top_Cart h3 span');
    if (cartCountSpan) {
        cartCountSpan.textContent = `(${data.totalItems} منتج)`;
    }

    // تحديث السعر الكلي في أسفل السلة
    const priceCartTotal = document.querySelector('.price_Cart_total');
    if (priceCartTotal) {
        priceCartTotal.textContent = data.totalPrice;
    }
}

// إزالة منتج من السلة
function removeItem(id) {
    fetch('remove-from-cart.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({id: id})
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartUI(data);
        }
    })
    .catch(error => {
        console.error('خطأ:', error);
        location.reload();
    });
}

// إضافة منتج للسلة (AJAX)
document.addEventListener('DOMContentLoaded', function() {
    const addCartButtons = document.querySelectorAll('.add-cart');
    
    addCartButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            let form = btn.closest('form');
            let formData = new FormData(form);

            fetch('add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateCartUI(data);
                    open_Cart();
                }
            })
            .catch(error => {
                console.error('خطأ:', error);
                alert('حدث خطأ أثناء إضافة المنتج');
            });
        });
    });
});

// تحميل بيانات السلة عند تحميل الصفحة
window.addEventListener('DOMContentLoaded', function() {
    fetch('get-cart-data.php')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartUI(data);
            }
        })
        .catch(error => {
            console.error('خطأ في تحميل بيانات السلة:', error);
        });
});