document.addEventListener('DOMContentLoaded', function() {
    const departemenSelect = document.getElementById('departemen');
    const supervisorInput = document.getElementById('supervisor');

    // Function to update penanggung jawab
    function updatePenanggungJawab(departemenId) {
        if (!departemenId) {
            supervisorInput.value = '';
            return;
        }

        fetch(`/get-supervisor/${departemenId}`)
            .then(response => response.json())
            .then(data => {
                // Set penanggung jawab value from response
                if (data.is_group && Array.isArray(data.group_members) && data.group_members.length > 0) {
                    // For group departments, show the list of members
                    supervisorInput.value = data.group_members.join(', ');
                } else {
                    // For individual departments, show the supervisor name
                    supervisorInput.value = data.supervisor || '';
                }
            })
            .catch(error => {
                console.error('Error fetching penanggung jawab data:', error);
                supervisorInput.value = '';
            });
    }

    // Event listener for target inspection change
    if (departemenSelect && supervisorInput) {
        // Initial load if value exists
        if (departemenSelect.value) {
            updatePenanggungJawab(departemenSelect.value);
        }

        // On change event
        departemenSelect.addEventListener('change', function() {
            updatePenanggungJawab(this.value);
        });
    }
});