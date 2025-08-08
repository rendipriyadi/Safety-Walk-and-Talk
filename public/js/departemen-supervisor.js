document.addEventListener('DOMContentLoaded', function() {
    const departemenSelect = document.getElementById('departemen');
    const supervisorInput = document.getElementById('supervisor');

    function updateSupervisor(departemenId) {
        if (!departemenId) {
            supervisorInput.value = '';
            return;
        }

        fetch(`/get-supervisor/${departemenId}`)
            .then(response => response.json())
            .then(data => {
                if (data.is_group && Array.isArray(data.group_members) && data.group_members.length > 0) {
                    supervisorInput.value = data.group_members.join(', ');
                } else {
                    supervisorInput.value = data.supervisor || '';
                }
            })
            .catch(error => {
                console.error('Error fetching supervisor data:', error);
                supervisorInput.value = '';
            });
    }

    if (departemenSelect && supervisorInput) {
        if (departemenSelect.value) {
            updateSupervisor(departemenSelect.value);
        }

        departemenSelect.addEventListener('change', function() {
            updateSupervisor(this.value);
        });
    }
});