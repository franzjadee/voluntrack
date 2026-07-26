// search_volunteer.js
export function initVolunteerSearch(options) {
    const { searchInputSelector, listContainerSelector, serviceFilterSelector, noItemsMessageSelector, data, formSelector, checkboxName } = options;

    const searchInput = document.querySelector(searchInputSelector);
    const listContainer = document.querySelector(listContainerSelector);
    const serviceFilter = document.querySelector(serviceFilterSelector);
    const noItemsMessage = document.querySelector(noItemsMessageSelector);
    let items = data || [];

    function renderItems() {
        const term = searchInput?.value.toLowerCase() || '';
        const serviceTerm = serviceFilter?.value || '';

        const filtered = items.filter(item => {
            const fullName = (item.first_name + ' ' + item.last_name).toLowerCase();
            const matchesName = fullName.includes(term);
            const matchesService = serviceTerm ? item.service === serviceTerm : true;
            return matchesName && matchesService;
        });

        listContainer.innerHTML = '';
        if (filtered.length === 0) {
            noItemsMessage && (noItemsMessage.style.display = 'block');
            return;
        } else {
            noItemsMessage && (noItemsMessage.style.display = 'none');
        }

        filtered.forEach(item => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center';
            li.innerHTML = `
                <span>${item.first_name} ${item.last_name} (${item.service})</span>
                ${checkboxName ? `<input type="checkbox" name="${checkboxName}" value="${item.id}">` : ''}
            `;
            listContainer.appendChild(li);
        });
    }

    searchInput?.addEventListener('input', renderItems);
    serviceFilter?.addEventListener('change', renderItems);

    // Allows updating the data dynamically
    return {
        setData: newData => { items = newData; renderItems(); },
        render: renderItems
    };
}
