$(function () {
  'use strict';

  const escape = (text) => $('<i>').text(text ?? '').html().replace(/"/g, '&quot;');
  const money = (value) => new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(Number(value) || 0);
  const icon = {};
  $('template[data-icon]').each(function () { icon[this.dataset.icon] = this.innerHTML; });

  // "30-Dec-2026 00:00:00" or "2026-12-30 00:00:00" -> table cell with a sortable value
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const dateCell = (value) => {
    const text = String(value ?? '');
    let match = text.match(/^(\d{4})-(\d{2})-(\d{2})(.*)$/);
    if (match) return `<td data-order="${escape(text)}">${match[3]} ${months[match[2] - 1]} ${match[1]}</td>`;
    match = text.match(/^(\d{2})-([A-Z][a-z]{2})-(\d{4})(.*)$/);
    if (!match) return '<td data-order="">–</td>';
    const month = String(months.indexOf(match[2]) + 1).padStart(2, '0');
    return `<td data-order="${match[3]}-${month}-${match[1]}${escape(match[4])}">${match[1]} ${match[2]} ${match[3]}</td>`;
  };
  const moneyCell = (value) => `<td class="num" data-order="${Number(value) || 0}">${money(value)}</td>`;
  const cell = (value) => `<td>${escape(value) || '–'}</td>`;
  const initials = (name) => {
    const words = String(name || '?').trim().split(/\s+/);
    return escape((words[0][0] + (words.length > 1 ? words.at(-1)[0] : '')).toUpperCase());
  };
  const person = (name, detail) => `<td data-order="${escape(name)}"><span class="person"><span class="avatar" aria-hidden="true">${initials(name)}</span><span>${escape(name || 'No name')}<small>${escape(detail)}</small></span></span></td>`;
  const link = (url, label, name) => `<a class="act" href="${url}" title="${label}" aria-label="${label}: ${escape(name)}">${icon[label]}</a>`;
  const remove = (url, name) => `<button type="button" class="act danger" data-delete="${url}" data-name="${escape(name)}" title="Delete" aria-label="Delete ${escape(name)}">${icon.Delete}</button>`;

  // Tables: search, sorting and pages; labels for the small-screen layout
  const tables = $('table.data').map(function () {
    const heads = $(this).find('thead th').map((_, th) => $(th).text().trim()).get();
    return $(this).DataTable({
      order: [[Number(this.dataset.orderCol || 0), this.dataset.orderDir || 'desc']],
      autoWidth: false,
      pageLength: 10,
      language: { search: 'Search', lengthMenu: '_MENU_ per page', info: '_START_ to _END_ of _TOTAL_', infoEmpty: 'No records', infoFiltered: '(from _MAX_)', emptyTable: 'No records yet.', zeroRecords: 'Nothing matches your search.', paginate: { previous: '‹', next: '›', first: '«', last: '»' } },
      drawCallback() {
        $(this).find('tbody tr').each(function () { $(this).children('td:not(.dt-empty)').each((i, td) => { td.dataset.label = heads[i]; }); });
      },
    });
  }).get();

  // Date filters
  const views = {
    donors: {
      rows: (data) => data.donnors.map((d) => `<tr>${cell(d.sno)}${person(d.name, d.address)}<td><span class="tag ${escape(d.donnor_type)}">${escape(d.donnor_type === 'permanent' ? 'Permanent' : 'Temporary')}</span></td>${cell(d.mobile)}<td class="num" data-order="${Number(d.fixed_donation) || 0}">${Number(d.fixed_donation) ? money(d.fixed_donation) : '–'}</td>${moneyCell(d.total_amount)}${dateCell(d.last_payment_date)}${dateCell(d.added_on)}<td class="acts">${link(`/payment/${d.id}`, 'Payments', d.name)}${link(`/edit/${d.id}`, 'Edit', d.name)}${remove(`/delete/${d.id}`, d.name)}</td></tr>`),
      total: (data) => data.totalDonations,
    },
    staff: {
      rows: (data) => data.staffs.map((s) => `<tr>${person(s.name, s.email)}${cell(s.mobile)}${moneyCell(s.total_amount_received)}${moneyCell(s.total_amount_expensed)}<td class="num" data-order="${s.net_total}"><b class="${s.net_total < 0 ? 'neg' : ''}">${money(s.net_total)}</b></td>${dateCell(s.added_on)}<td class="acts">${link(`/staff_details/${s.id}`, 'Details', s.name)}${link(`/staff_edit/${s.id}`, 'Edit', s.name)}${remove(`/staff_delete/${s.id}`, s.name)}</td></tr>`),
    },
    expenses: {
      rows: (data) => data.expenses.map((e) => `<tr><td><span class="two">${escape(e.expense_name)}<small>${escape(e.expense_desc)}</small></span></td>${moneyCell(e.amount)}<td><span class="two">${escape(e.payment_type)}<small>${escape(e.transaction_id)}</small></span></td>${cell(e.bill_no)}${cell(e.expensed_by)}${dateCell(e.added_on)}<td class="acts">${link(`/expense_edit/${e.id}`, 'Edit', e.expense_name)}${remove(`/expence_delete/${e.id}`, e.expense_name)}</td></tr>`),
      total: (data) => data.totalExpenses,
    },
  };

  $('form[data-filter]').on('submit', function (event) {
    event.preventDefault();
    const form = this;
    const view = views[form.dataset.filter];
    const button = $(form).find('button[type=submit]').prop('disabled', true);
    $.getJSON(form.action, $(form).serialize())
      .done((data) => {
        const rows = $(view.rows(data).join(''));
        tables[0].clear().rows.add(rows).draw();
        if (view.total) $('#total').text(money(view.total(data)));
        $('[data-export]').each(function () { this.value = form.elements[this.dataset.export]?.value ?? ''; });
      })
      .fail(() => alert('The data could not be loaded. Please try again.'))
      .always(() => button.prop('disabled', false));
  });

  // Dialogs
  $(document).on('click', '[data-delete]', function () {
    const dialog = $('#confirmDelete');
    dialog.find('form').attr('action', this.dataset.delete);
    dialog.find('[data-name]').text(this.dataset.name);
    dialog[0].showModal();
  });
  $(document).on('click', '[data-close]', function () { $(this).closest('dialog')[0].close(); });
  $('dialog').on('click', function (event) { if (event.target === this) this.close(); });

  $(document).on('click', '[data-edit-payment]', function () {
    const form = $('#editPayment form')[0];
    Object.entries(JSON.parse(this.dataset.editPayment)).forEach(([name, value]) => { form.elements[name].value = value ?? ''; });
    $(form).find('.alert').prop('hidden', true);
    $('#editPayment')[0].showModal();
  });
  $('#editPayment form').on('submit', function (event) {
    event.preventDefault();
    $.post({ url: this.action, data: $(this).serialize(), headers: { Accept: 'application/json' } })
      .done(() => location.reload())
      .fail((xhr) => $(this).find('.alert').text(xhr.responseJSON?.message || 'The payment could not be saved.').prop('hidden', false));
  });

  // Add donor: temporary donors give their first payment right away
  const type = $('#firstPayment').length ? $('#donor_type') : $();
  const togglePayment = () => {
    const temporary = type.val() === 'temporary';
    $('#firstPayment').prop('hidden', !temporary).find('[data-needed]').prop('required', temporary);
  };
  type.on('change', togglePayment);
  if (type.length) togglePayment();

  // Menu on small screens
  const menu = (open) => {
    $('#sidebar').toggleClass('open', open);
    $('#scrim').prop('hidden', !open);
    $('#menuOpen').attr('aria-expanded', open);
    if (open) $('#sidebar a').first().trigger('focus');
  };
  $('#menuOpen').on('click', () => menu(true));
  $('#scrim').on('click', () => menu(false));
  $(document).on('keydown', (event) => { if (event.key === 'Escape' && $('#sidebar').hasClass('open')) { menu(false); $('#menuOpen').trigger('focus'); } });
});
