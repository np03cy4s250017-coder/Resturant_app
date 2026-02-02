(function () {
  // Live menu search
  const searchInput = document.getElementById('menuSearch');
  const categorySelect = document.getElementById('categorySelect');
  const results = document.getElementById('menuResults');
  const clearBtn = document.getElementById('clearFilters');

  function buildQuery() {
    const q = searchInput ? searchInput.value.trim() : '';
    const cat = categorySelect ? categorySelect.value : '';
    const params = new URLSearchParams();
    params.set('url', 'search');
    params.set('q', q);
    if (cat) params.set('category', cat);
    return params.toString();
  }

  let timer = null;
  async function doSearch() {
    if (!results || !searchInput) return;

    const baseSearchUrl = searchInput.getAttribute('data-search-url');
    if (!baseSearchUrl) return;

    const fullUrl = baseSearchUrl + (baseSearchUrl.includes('?') ? '&' : '?') + buildQuery();

    try {
      const res = await fetch(fullUrl, { headers: { 'X-Requested-With': 'fetch' } });
      const html = await res.text();
      results.innerHTML = html;
    } catch (e) {
      // keep it quiet for student project
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(doSearch, 250);
    });
  }

  if (categorySelect) {
    categorySelect.addEventListener('change', function () {
      doSearch();
    });
  }

  if (clearBtn && searchInput && categorySelect) {
    clearBtn.addEventListener('click', function () {
      searchInput.value = '';
      categorySelect.value = '';
      doSearch();
    });
  }

  // Admin order status update
  const updateBtn = document.getElementById('updateStatusBtn');
  const statusSelect = document.getElementById('statusSelect');
  const statusMsg = document.getElementById('statusMsg');
  const badgeWrap = document.getElementById('orderStatusBadge');

  if (updateBtn && statusSelect) {
    updateBtn.addEventListener('click', async function () {
      const endpoint = updateBtn.getAttribute('data-endpoint');
      const orderId = updateBtn.getAttribute('data-order-id');
      const csrf = updateBtn.getAttribute('data-csrf');
      const status = statusSelect.value;

      if (!endpoint || !orderId || !csrf) return;

      if (statusMsg) statusMsg.textContent = 'Updating...';

      const body = new URLSearchParams();
      body.set('csrf_token', csrf);
      body.set('order_id', orderId);
      body.set('status', status);

      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: body.toString()
        });

        const data = await res.json();
        if (data && data.success) {
          if (statusMsg) statusMsg.textContent = 'Updated successfully.';
          // simple badge refresh by reloading part of the page (fast and safe)
          if (badgeWrap) {
            // small badge mapping on client side
            const map = {
              pending: 'badge-warning',
              preparing: 'badge-info',
              ready: 'badge-success',
              completed: 'badge-dark'
            };
            const cls = map[data.status] || 'badge-muted';
            const label = (data.status || '').charAt(0).toUpperCase() + (data.status || '').slice(1);
            badgeWrap.innerHTML = '<span class="badge ' + cls + '">' + label + '</span>';
          }
        } else {
          if (statusMsg) statusMsg.textContent = (data && data.message) ? data.message : 'Update failed.';
        }
      } catch (e) {
        if (statusMsg) statusMsg.textContent = 'Network error.';
      }
    });
  }
})();