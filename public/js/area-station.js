document.addEventListener('DOMContentLoaded', function() {
    console.log('area-station.js loaded');

    const areaSelect = document.getElementById('area_id');
    const stationSelect = document.getElementById('penanggung_jawab_id');
    const supervisorInput = document.getElementById('supervisor');

    const areaStationMap = {
        '1': {
            allSupervisors: 'Aris Setiawan, Rachmad Haryono, Hadi Djohansyah, Helmy Sundani, Sarifudin Raysan, Bayu Putra Trianto, Joni Rahman, Tri Widardi, Asept Surachaman',
            stations: [
                { id: 1, name: 'LV Assembly', supervisor: 'Aris Setiawan' },
                { id: 2, name: 'LV Box', supervisor: 'Rachmad Haryono' },
                { id: 3, name: 'LV Module', supervisor: 'Hadi Djohansyah' },
                { id: 4, name: 'MV Assembly', supervisor: 'Helmy Sundani' },
                { id: 5, name: 'Prefabrication', supervisor: 'Sarifudin Raysan' },
                { id: 6, name: 'Packing', supervisor: 'Bayu Putra Trianto' },
                { id: 7, name: 'Tool Store', supervisor: 'Joni Rahman' },
                { id: 8, name: 'General', supervisor: 'Tri Widardi' },
                { id: 9, name: 'General', supervisor: 'Asept Surachaman' }
            ]
        },
        '2': {
            allSupervisors: 'Ishak Marthen, Sirad Nova Mihardi, Arif Hadi Rizali',
            stations: [
                { id: 10, name: 'QC LV', supervisor: 'Ishak Marthen' },
                { id: 11, name: 'QC MV', supervisor: 'Sirad Nova Mihardi' },
                { id: 12, name: 'IQC', supervisor: 'Abduh Al Agani' },
                { id: 13, name: 'General', supervisor: 'Arif Hadi Rizali' }
            ]
        },
        '3': {
            allSupervisors: 'Suhendra, Wahyu Wahyudin',
            stations: [
                { id: 14, name: 'Warehouse', supervisor: 'Suhendra' },
                { id: 15, name: 'Warehouse', supervisor: 'Wahyu Wahyudin' }
            ]
        }
    };

    function updateStations(areaId) {
        stationSelect.innerHTML = '<option value="">Pilih Station</option>';
        
        if (!areaId) {
            supervisorInput.value = '';
            return;
        }
        
        supervisorInput.value = areaStationMap[areaId].allSupervisors;
        
        const stations = areaStationMap[areaId].stations;
        stations.forEach(station => {
            const option = document.createElement('option');
            option.value = station.id;
            option.textContent = station.name;
            stationSelect.appendChild(option);
        });
        
        console.log(`Stations updated for area ID: ${areaId}`);
        
        const selectedStation = stationSelect.getAttribute('data-selected');
        if (selectedStation) {
            const options = stationSelect.querySelectorAll('option');
            for (let option of options) {
                if (option.value === selectedStation) {
                    option.selected = true;
                    updateSupervisor(selectedStation, areaId);
                    break;
                }
            }
        }
    }

    function updateSupervisor(stationId, areaId) {
        if (!stationId || stationId === '') {
            if (areaId) {
                supervisorInput.value = areaStationMap[areaId].allSupervisors;
            } else {
                supervisorInput.value = '';
            }
            return;
        }
        
        const area = areaStationMap[areaId];
        if (!area) return;
        
        const station = area.stations.find(s => s.id == stationId);
        if (station) {
            supervisorInput.value = station.supervisor;
            console.log(`Supervisor updated for station ID: ${stationId} - ${station.supervisor}`);
        }
    }

    if (areaSelect) {
        areaSelect.addEventListener('change', function() {
            const areaId = this.value;
            updateStations(areaId);
        });
    }
    
    if (stationSelect) {
        stationSelect.addEventListener('change', function() {
            const stationId = this.value;
            const areaId = areaSelect.value;
            updateSupervisor(stationId, areaId);
        });
    }
    
    if (areaSelect && areaSelect.value) {
        updateStations(areaSelect.value);
        
        setTimeout(() => {
            if (stationSelect.getAttribute('data-selected')) {
                const selectedStation = stationSelect.getAttribute('data-selected');
                const options = stationSelect.querySelectorAll('option');
                for (let option of options) {
                    if (option.value === selectedStation) {
                        option.selected = true;
                        updateSupervisor(selectedStation, areaSelect.value);
                        break;
                    }
                }
            }
        }, 100);
    }
});