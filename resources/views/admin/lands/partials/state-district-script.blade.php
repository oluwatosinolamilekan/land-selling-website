<script>
    const adminState = document.getElementById('adminStateSelect');
    const adminDistrict = document.getElementById('adminDistrictSelect');
    const selectedDistrictId = "{{ old('district_id', $land->district_id ?? '') }}";

    adminState?.addEventListener('change', async function () {
        adminDistrict.innerHTML = '<option value="">Select district</option>';
        if (!this.value) return;
        const res = await fetch(`/api/states/${this.value}/districts`);
        const payload = await res.json();
        const districts = Array.isArray(payload) ? payload : (payload.data || []);
        districts.forEach((district) => {
            const option = document.createElement('option');
            option.value = district.id;
            option.textContent = district.name;
            if (String(district.id) === String(selectedDistrictId)) option.selected = true;
            adminDistrict.appendChild(option);
        });
    });
</script>
