<template>
    <div class="w-full h-full">
        <svg ref="chart" class="w-full h-full"></svg>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import * as d3 from 'd3';

const props = defineProps({
    data: {
        type: Array,
        required: true
    }
});

const chart = ref(null);

const drawChart = () => {
    if (!props.data.length || !chart.value) return;

    d3.select(chart.value).selectAll("*").remove();

    const svg = d3.select(chart.value);
    const margin = { top: 20, right: 20, bottom: 40, left: 50 };
    const width = chart.value.clientWidth - margin.left - margin.right;
    const height = chart.value.clientHeight - margin.top - margin.bottom;

    const g = svg.append("g")
        .attr("transform", `translate(${margin.left},${margin.top})`);

    // Scales
    const x = d3.scaleBand()
        .domain(props.data.map(d => d.month))
        .range([0, width])
        .padding(0.3);

    const y = d3.scaleLinear()
        .domain([
            d3.min(props.data, d => Math.min(0, d.profit)),
            d3.max(props.data, d => Math.max(0, d.profit))
        ])
        .range([height, 0]);

    // Axes
    g.append("g")
        .attr("transform", `translate(0,${height})`)
        .call(d3.axisBottom(x))
        .selectAll("text")
        .attr("transform", "rotate(-45)")
        .attr("text-anchor", "end")
        .attr("dx", "-.8em")
        .attr("dy", ".15em");

    g.append("g")
        .call(d3.axisLeft(y));

    // Zero line
    g.append("line")
        .attr("stroke", "#ccc")
        .attr("stroke-width", 1)
        .attr("x1", 0)
        .attr("y1", y(0))
        .attr("x2", width)
        .attr("y2", y(0));

    // Bars
    g.selectAll(".bar")
        .data(props.data)
        .enter().append("rect")
        .attr("class", "bar")
        .attr("x", d => x(d.month))
        .attr("width", x.bandwidth())
        .attr("y", d => d.profit >= 0 ? y(d.profit) : y(0))
        .attr("height", d => Math.abs(y(0) - y(d.profit)))
        .attr("fill", d => d.profit >= 0 ? "#16a34a" : "#dc2626");

    // Profit labels
    g.selectAll(".value")
        .data(props.data)
        .enter().append("text")
        .attr("class", "value")
        .attr("x", d => x(d.month) + x.bandwidth() / 2)
        .attr("y", d => d.profit >= 0 ? y(d.profit) - 5 : y(0) + 15)
        .attr("text-anchor", "middle")
        .attr("fill", d => d.profit >= 0 ? "black" : "white")
        .text(d => `$${d.profit.toFixed(0)}`);

    // Trades below x-axis
    g.selectAll(".trades")
        .data(props.data)
        .enter().append("text")
        .attr("class", "trades")
        .attr("x", d => x(d.month) + x.bandwidth() / 2)
        .attr("y", height + 30)
        .attr("text-anchor", "middle")
        .attr("font-size", "10px")
        .text(d => `${d.trades} trades`);
};

onMounted(() => {
    drawChart();
    window.addEventListener('resize', drawChart);
});

watch(() => props.data, drawChart, { deep: true });
</script>
