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

    // Clear previous chart
    d3.select(chart.value).selectAll("*").remove();

    const svg = d3.select(chart.value);
    const margin = { top: 20, right: 20, bottom: 30, left: 50 };
    const width = chart.value.clientWidth - margin.left - margin.right;
    const height = chart.value.clientHeight - margin.top - margin.bottom;

    const g = svg.append("g")
        .attr("transform", `translate(${margin.left},${margin.top})`);

    // Parse dates and format data
    const parseDate = d3.timeParse("%Y-%m-%d");
    const formattedData = props.data.map(d => ({
        date: parseDate(d.date),
        profit: +d.profit
    }));

    // Set scales
    const x = d3.scaleBand()
        .domain(formattedData.map(d => d.date))
        .range([0, width])
        .padding(0.1);

    const y = d3.scaleLinear()
        .domain([
            d3.min(formattedData, d => Math.min(0, d.profit)),
            d3.max(formattedData, d => Math.max(0, d.profit))
        ])
        .range([height, 0]);

    // Axes
    g.append("g")
        .attr("transform", `translate(0,${height})`)
        .call(
            d3.axisBottom(x)
                .tickFormat(d => d3.timeFormat("%d %b")(d))
                .tickValues(x.domain().filter((_, i) => i % Math.ceil(formattedData.length / 5) === 0))
        );

    g.append("g").call(d3.axisLeft(y));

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
        .data(formattedData)
        .enter()
        .append("rect")
        .attr("class", "bar")
        .attr("x", d => x(d.date))
        .attr("width", x.bandwidth())
        .attr("y", d => d.profit >= 0 ? y(d.profit) : y(0))
        .attr("height", d => Math.abs(y(0) - y(d.profit)))
        .attr("fill", d => d.profit >= 0 ? "#16a34a" : "#dc2626");
};

onMounted(() => {
    drawChart();
    window.addEventListener('resize', drawChart);
});

watch(() => props.data, drawChart, { deep: true });
</script>
