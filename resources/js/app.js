import './bootstrap';

import Chart from 'chart.js/auto';

new Chart(document.getElementById('moneyChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'],
        datasets: [
            {
                label: 'Income',
                data: [9000,11000,10000,12000,11500,7000,8500],
                backgroundColor: '#7C7CF4',
                borderRadius: 10
            },
            {
                label: 'Expense',
                data: [7000,9000,9500,10000,9800,6000,7200],
                backgroundColor: '#C9C7FF',
                borderRadius: 10
            }
        ]
    },
    options: {
        plugins:{ legend:{ display:false }},
        scales:{ x:{ grid:{display:false}}, y:{ grid:{display:false}}}
    }
});

new Chart(document.getElementById('budgetChart'), {
    type: 'doughnut',
    data: {
        datasets: [{
            data: [70,30],
            backgroundColor: ['#7C7CF4','#ECEBFF'],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '75%',
        plugins:{ legend:{ display:false }}
    }
    
});

