document.getElementById("addForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  formData.append("action", "add");

  fetch("actions.php", {
    method: "POST",
    body: formData
  }).then(() => {
    alert("✅ Букет добавлен");
    location.reload();
  });
});

function updateBouquet(id) {
  const card = document.querySelector(`.card[data-id='${id}']`);

  const title = card.querySelector(".title-input").value;
  const description = card.querySelector(".description-input").value;
  const price = card.querySelector(".price-input").value;
  const image = card.querySelector(".image-name").value;
  const tags = card.querySelector(".tags-input").value;

  const formData = new URLSearchParams();
  formData.append("action", "update");
  formData.append("id", id);
  formData.append("title", title);
  formData.append("description", description);
  formData.append("price", price);
  formData.append("image", image);
  formData.append("tags", tags);

  fetch("actions.php", {
    method: "POST",
    body: formData
  }).then(() => {
    alert("💾 Букет обновлён");
    card.style.borderColor = "#69c56d";
    setTimeout(() => (card.style.borderColor = ""), 1000);
  });
}



function deleteBouquet(id) {
  if (confirm("Удалить букет?")) {
    fetch("actions.php", {
      method: "POST",
      body: new URLSearchParams({ action: "delete", id })
    }).then(() => {
      alert("🗑️ Букет удалён");
      location.reload();
    });
  }
}

document.getElementById("dropZone").addEventListener("click", () => {
  document.getElementById("imageUpload").click();
});

document.getElementById("dropZone").addEventListener("dragover", (e) => {
  e.preventDefault();
  dropZone.classList.add("dragover");
});

document.getElementById("dropZone").addEventListener("dragleave", () => {
  dropZone.classList.remove("dragover");
});

document.getElementById("dropZone").addEventListener("drop", (e) => {
  e.preventDefault();
  dropZone.classList.remove("dragover");

  const file = e.dataTransfer.files[0];
  document.getElementById("imageUpload").files = e.dataTransfer.files;
  document.getElementById("imageName").value = file.name;

  const reader = new FileReader();
  reader.onload = (event) => {
    document.getElementById("previewImage").src = event.target.result;
    document.getElementById("previewContainer").style.display = "block";
  };
  reader.readAsDataURL(file);
});

document.getElementById("imageUpload").addEventListener("change", function () {
  const file = this.files[0];
  if (!file) return;

  document.getElementById("imageName").value = file.name;

  const reader = new FileReader();
  reader.onload = (event) => {
    document.getElementById("previewImage").src = event.target.result;
    document.getElementById("previewContainer").style.display = "block";
  };
  reader.readAsDataURL(file);
});

function triggerImageUpload(id) {
  const card = document.querySelector(`.card[data-id='${id}']`);
  const input = card.querySelector('.image-upload');
  if (input) input.click();
}

function handleImageChange(event, id) {
  const file = event.target.files[0];
  if (!file) return;

  const card = document.querySelector(`.card[data-id='${id}']`);
  const preview = card.querySelector(".thumb");
  const imageNameField = card.querySelector(".image-name");

  const reader = new FileReader();
  reader.onload = function(e) {
    preview.src = e.target.result;
  };
  reader.readAsDataURL(file);

}
function updateOrder(id) {
  const row = document.querySelector(`tr[data-id='${id}']`);
  const statusCheckbox = row.querySelector(".status-toggle");
  const status = statusCheckbox && statusCheckbox.checked ? "done" : "pending";

  const data = {
    id,
    bouquet: row.querySelector(".bouquet-input").value,
    price: row.querySelector(".price-input").value,
    name: row.querySelector(".name-input").value,
    phone: row.querySelector(".phone-input").value,
    date: row.querySelector(".date-input").value,
    address: row.querySelector(".address-input").value,
    status,
    quantity: row.querySelector(".quantity-input").value,
    volume: row.querySelector(".volume-input").value,
    style: row.querySelector(".style-input").value,
    color: row.querySelector(".color-input").value,
    comment: row.querySelector(".comment-input").value,
    topper: row.querySelector(".topper-input").value,
    toy: row.querySelector(".toy-input").value,
    rose_type: row.querySelector(".rose-type-input").value,
    rose_color: row.querySelector(".rose-color-input").value
  };

  fetch("ajax/update_order.php", {
    method: "POST",
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(res => res.text())
  .then(text => {
    try {
      const result = JSON.parse(text);
      if (result.status === "success") {
        alert(result.message || "✅ Заказ обновлён");
        row.style.borderColor = "#69c56d";
        setTimeout(() => (row.style.borderColor = ""), 1000);
      } else {
        alert("❌ Ошибка обновления");
      }
    } catch (e) {
      console.error("⚠️ Ответ сервера не JSON:", text);
      alert("❌ Некорректный ответ от сервера");
    }
  });
}



function deleteOrder(id) {
  if (!confirm("Удалить заказ?")) return;

  fetch("ajax/delete_order.php", {
    method: "POST",
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id })
  })
  .then(res => res.json())
  .then(result => {
    alert(result.message || "🗑️ Заказ удалён"); // ✅ Добавлено сообщение
    if (result.status === "success") {
      document.querySelector(`tr[data-id='${id}']`).remove();
    } else {
      alert("❌ Ошибка удаления");
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".status-toggle").forEach(checkbox => {
    checkbox.addEventListener("change", function() {
      const row = this.closest("tr");
      const id = row.getAttribute("data-id");
      const newStatus = this.checked ? "done" : "pending";

      fetch("../ajax/update_status.php", {
        method: "POST",
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status: newStatus })
      })
      .then(res => res.json())
      .then(result => {
        if (result.status === "success") {
          row.style.backgroundColor = newStatus === "done" ? "#e1f6e4" : "";
        } else {
          alert("⚠️ Ошибка обновления статуса");
        }
      });
    });
  });
});



