// Démonstration locale. Aucun envoi de données.
const editor = document.querySelector('#editor');
const confirmationBox = document.querySelector('#confirmation');

if (editor) {
  const form = editor.querySelector('form');
  const title = editor.querySelector('h2');
  const originalTitle = title.textContent;

  document.querySelector('#add').onclick = () => {
    form.reset();
    title.textContent = originalTitle;
    editor.showModal();
  };

  document.querySelectorAll('.edit').forEach(button => {
    button.onclick = () => {
      const record = JSON.parse(button.dataset.record);
      form.reset();
      for (const key in record) {
        if (form.elements[key]) form.elements[key].value = record[key] ?? '';
      }
      title.textContent = originalTitle.replace('Ajouter', 'Modifier');
      editor.showModal();
    };
  });

  document.querySelectorAll('table .delete').forEach(button => {
    button.onclick = () => {
      const cells = button.closest('tr').cells;
      confirmationBox.querySelector('p').textContent =
        cells[0].textContent + ' · ' + cells[1].textContent + ' — Mode aperçu, aucune donnée ne sera supprimée.';
      confirmationBox.showModal();
    };
  });

  document.querySelectorAll('dialog .cancel, dialog .delete').forEach(button => {
    button.onclick = () => button.closest('dialog').close();
  });
  form.onsubmit = event => {
    event.preventDefault();
    editor.close();
  };
}

// Recherche des clients et historique par véhicule
function filterRows(value) {
  let count = 0;
  document.querySelectorAll('tbody tr').forEach(row => {
    const text = row.cells[0].textContent.toLowerCase();
    row.hidden = !text.includes(value.toLowerCase().trim());
    if (!row.hidden) count++;
  });
  document.querySelector('#empty').hidden = count > 0;
}

const search = document.querySelector('.search input');
if (search) {
  search.form.onsubmit = event => {
    event.preventDefault();
    filterRows(search.value);
  };
  search.oninput = () => filterRows(search.value);
}

const vehicle = document.querySelector('.search select');
if (vehicle) {
  vehicle.onchange = () => filterRows(vehicle.value ? vehicle.selectedOptions[0].text : '');
}
