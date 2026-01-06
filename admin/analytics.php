<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<canvas id="chart"></canvas>
<script>
fetch('/api.php?stats=1&key=API_KEY')
.then(r=>r.json())
.then(d=>{
 new Chart(document.getElementById('chart'),{
  type:'line',
  data:{labels:d.labels,datasets:[{label:'Clicks',data:d.data}]}
 })
});
</script>
