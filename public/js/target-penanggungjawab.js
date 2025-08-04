document.addEventListener('DOMContentLoaded', function() {
    const departemenSelect = document.getElementById('departemen');
    const supervisorInput = document.getElementById('supervisor');
    
    // Map departments to supervisors using the new ID system
    const departmentSupervisors = {
        // Areas (Groups)
        '1': ['Aris Setiawan', 'Rachmad Haryono', 'Hadi Djohansyah', 'Helmy Sundani', 
               'Sarifudin Raysan', 'Bayu Putra Trianto', 'Joni Rahman', 'Tri Widardi', 'Asept Surachaman'],
        '2': ['Ishak Marthen', 'Sirad Nova Mihardi', 'Arif Hadi Rizali'],
        '3': ['Suhendra', 'Wahyu Wahyudin'],
        
        // Individual Stations
        '4': 'Aris Setiawan',
        '5': 'Rachmad Haryono',
        '6': 'Hadi Djohansyah',
        '7': 'Helmy Sundani',
        '8': 'Sarifudin Raysan',
        '9': 'Bayu Putra Trianto',
        '10': 'Joni Rahman',
        '11': 'Ishak Marthen',
        '12': 'Sirad Nova Mihardi',
        '13': 'Abduh Al Agani'
    };

    // Function to update penanggung jawab
    function updatePenanggungJawab(departmentValue) {
        if (!departmentValue) {
            supervisorInput.value = '';
            return;
        }

        const supervisorValue = departmentSupervisors[departmentValue];
        
        if (Array.isArray(supervisorValue)) {
            // For group departments, join the names
            supervisorInput.value = supervisorValue.join(', ');
        } else {
            // For individual departments
            supervisorInput.value = supervisorValue || '';
        }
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