(function () {
    'use strict';

    const form = document.getElementById('satuanMenuForm');
    if (!form) return;
    const container = document.getElementById('satuanGroups');
    const groupTemplate = document.getElementById('satuanGroupTemplate');
    const childTemplate = document.getElementById('satuanChildTemplate');
    const groupRows = function () { return Array.from(container.children); };
    const childRows = function (group) { return Array.from(group.querySelector('[data-group-children]').children); };
    const isVisible = function (value) { return value === true || value === 1 || value === '1'; };

    function updateDestination(row) {
        const select = row.querySelector('select');
        const edit = row.querySelector('[data-edit-unit]');
        const url = select.selectedOptions[0]?.dataset.editUrl;
        edit.hidden = !url;
        if (url) edit.href = url;
        else edit.removeAttribute('href');
    }

    function refresh() {
        const groups = groupRows();
        document.getElementById('satuanGroupsEmpty').hidden = groups.length > 0;
        document.getElementById('addSatuanGroup').disabled = groups.length >= 20;
        groups.forEach(function (group, groupIndex) {
            const name = group.querySelector('[data-group-field="label"]').value.trim();
            group.querySelector('[data-group-heading]').textContent = (groupIndex + 1) + '. ' + (name || 'Kelompok baru');
            group.querySelector('[data-action="group-up"]').disabled = groupIndex === 0;
            group.querySelector('[data-action="group-down"]').disabled = groupIndex === groups.length - 1;
            group.querySelectorAll('[data-group-field]').forEach(function (field) {
                field.name = 'groups[' + groupIndex + '][' + field.dataset.groupField + ']';
            });
            const children = childRows(group);
            group.querySelector('[data-action="child-add"]').disabled = children.length >= 40;
            children.forEach(function (row, childIndex) {
                row.querySelector('[data-child-heading]').textContent = 'Submenu ' + (childIndex + 1);
                row.querySelector('[data-action="child-up"]').disabled = childIndex === 0;
                row.querySelector('[data-action="child-down"]').disabled = childIndex === children.length - 1;
                row.querySelectorAll('[data-child-field]').forEach(function (field) {
                    field.name = 'groups[' + groupIndex + '][children][' + childIndex + '][' + field.dataset.childField + ']';
                });
            });
        });
    }

    function addChild(group, data = {}) {
        const row = childTemplate.content.firstElementChild.cloneNode(true);
        row.querySelector('[data-child-field="label"]').value = data.label || '';
        const select = row.querySelector('select');
        select.value = data.unit_id || '';
        row.querySelector('input[type="checkbox"]').checked = isVisible(data.visible ?? true);
        if (data.unit_id && !select.value) {
            const option = new Option('Halaman tidak tersedia — pilih halaman lain', String(data.unit_id));
            option.disabled = true;
            option.selected = true;
            select.appendChild(option);
        }
        group.querySelector('[data-group-children]').appendChild(row);
        updateDestination(row);
        return row;
    }

    function addGroup(data = {}) {
        const group = groupTemplate.content.firstElementChild.cloneNode(true);
        group.querySelector('[data-group-field="label"]').value = data.label || '';
        group.querySelector('input[type="checkbox"]').checked = isVisible(data.visible ?? true);
        container.appendChild(group);
        (Array.isArray(data.children) ? data.children : []).forEach(function (child) { addChild(group, child); });
        return group;
    }

    document.getElementById('addSatuanGroup').addEventListener('click', function () {
        const group = addGroup();
        refresh();
        group.querySelector('[data-group-field="label"]').focus();
    });
    container.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button || button.disabled) return;
        const group = button.closest('[data-menu-group]');
        const row = button.closest('[data-menu-child]');
        const action = button.dataset.action;
        if (action === 'group-up') group.previousElementSibling?.before(group);
        if (action === 'group-down') group.nextElementSibling?.after(group);
        if (action === 'group-remove') group.remove();
        if (action === 'child-up') row.previousElementSibling?.before(row);
        if (action === 'child-down') row.nextElementSibling?.after(row);
        if (action === 'child-remove') row.remove();
        if (action === 'child-add') {
            const added = addChild(group);
            added.querySelector('input[type="text"]').focus();
        }
        refresh();
    });
    container.addEventListener('input', function (event) {
        if (event.target.matches('[data-group-field="label"]')) refresh();
    });
    container.addEventListener('change', function (event) {
        if (!event.target.matches('select')) return;
        const row = event.target.closest('[data-menu-child]');
        const label = row.querySelector('[data-child-field="label"]');
        if (!label.value.trim() && event.target.value) label.value = event.target.selectedOptions[0].textContent;
        updateDestination(row);
    });
    form.addEventListener('submit', refresh);

    const initial = JSON.parse(document.getElementById('satuanMenuInitial').textContent);
    if (!Array.isArray(initial)) return;
    initial.forEach(addGroup);
    refresh();
    document.getElementById('saveSatuanMenu').disabled = false;
})();
