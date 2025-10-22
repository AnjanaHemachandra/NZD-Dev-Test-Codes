(function () {
  // Filters team members by selected department and country
  function filterMembers(deptVal, countryVal) {
    const members = document.querySelectorAll('.team-member');

    members.forEach(member => {
      // Check if each member matches both selected filters
      const matchesDept = !deptVal || member.classList.contains(deptVal);
      const matchesCountry = !countryVal || member.classList.contains(countryVal);

      // Show only members matching both filters
      member.style.display = (matchesDept && matchesCountry) ? '' : 'none';
    });
  }

  // Run when the page is fully loaded
  document.addEventListener('DOMContentLoaded', function () {
    const deptSelect = document.getElementById('department-select');
    const countrySelect = document.getElementById('country-select');

    // Exit if dropdowns are missing
    if (!deptSelect || !countrySelect) return;

    // Trigger filtering when either dropdown changes
    function handleChange() {
      filterMembers(deptSelect.value, countrySelect.value);
    }

    deptSelect.addEventListener('change', handleChange);
    countrySelect.addEventListener('change', handleChange);

    // Initial load: show all members
    filterMembers('', '');
  });
})();