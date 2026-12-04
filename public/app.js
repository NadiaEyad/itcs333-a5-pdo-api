const apiUrl = 'api/products.php';

const form = document.getElementById('productForm');
const nameInput = document.getElementById('name');
const priceInput = document.getElementById('price');
const stockInput = document.getElementById('stock');
const message = document.getElementById('message');
const productsBody = document.getElementById('products');
const saveButton = form.querySelector('button[type="submit"]');

let editingId = null;

function showMessage(text) {
    message.textContent = text;
}

function showProducts(productList) {
    productsBody.innerHTML = '';

    productList.forEach(function(product) {
        const row = document.createElement('tr');

        const idCell = document.createElement('td');
        idCell.textContent = product.id;
        row.appendChild(idCell);

        const nameCell = document.createElement('td');
        nameCell.textContent = product.name;
        row.appendChild(nameCell);

        const priceCell = document.createElement('td');
        priceCell.textContent = product.price;
        row.appendChild(priceCell);

        const stockCell = document.createElement('td');
        stockCell.textContent = product.stock;
        row.appendChild(stockCell);

        const actionsCell = document.createElement('td');

        const editButton = document.createElement('button');
        editButton.type = 'button';
        editButton.textContent = 'Edit';
        editButton.addEventListener('click', function() {
            editProduct(product);
        });
        actionsCell.appendChild(editButton);

        const deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', function() {
            deleteProduct(product.id);
        });
        actionsCell.appendChild(deleteButton);

        row.appendChild(actionsCell);
        productsBody.appendChild(row);
    });
}

async function loadProducts() {
    try {
        const response = await fetch(apiUrl);
        const productList = await response.json();

        if (!response.ok) {
            throw new Error(productList.error || 'Could not load products');
        }

        showProducts(productList);
    } catch (error) {
        showMessage(error.message);
    }
}

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    const product = {
        name: nameInput.value.trim(),
        price: Number(priceInput.value),
        stock: Number(stockInput.value)
    };

    let url = apiUrl;
    let method = 'POST';
    const wasEditing = editingId !== null;

    if (wasEditing) {
        url += '?id=' + encodeURIComponent(editingId);
        method = 'PUT';
    }

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(product)
        });

        const result = await response.json();

        if (!response.ok) {
            let errorText = result.error || 'Could not save the product';

            if (result.fields) {
                errorText = Object.values(result.fields).join(', ');
            }

            throw new Error(errorText);
        }

        form.reset();
        editingId = null;
        saveButton.textContent = 'Save';

        if (wasEditing) {
            showMessage('Product updated');
        } else {
            showMessage('Product added');
        }

        loadProducts();
    } catch (error) {
        showMessage(error.message);
    }
});

function editProduct(product) {
    editingId = product.id;
    nameInput.value = product.name;
    priceInput.value = product.price;
    stockInput.value = product.stock;
    saveButton.textContent = 'Update';
    showMessage('Edit the product, then click Update');
}

async function deleteProduct(id) {
    if (!confirm('Delete this product?')) {
        return;
    }

    try {
        const response = await fetch(apiUrl + '?id=' + encodeURIComponent(id), {
            method: 'DELETE'
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || 'Could not delete the product');
        }

        showMessage('Product deleted');
        loadProducts();
    } catch (error) {
        showMessage(error.message);
    }
}

loadProducts();