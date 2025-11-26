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

    const parseDate = d3.timeParse("%Y-%m-%d");
    const formattedData = props.data.map(d => ({
        date: parseDate(d.date),
        value: +d.value
    }));

    const x = d3.scaleTime()
        .domain(d3.extent(formattedData, d => d.date))
        .range([0, width]);

    const y = d3.scaleLinear()
        .domain([
            d3.min(formattedData, d => d.value),
            d3.max(formattedData, d => d.value)
        ])
        .range([height, 0]);

    const line = d3.line()
        .x(d => x(d.date))
        .y(d => y(d.value));

    g.append("g")
        .attr("transform", `translate(0,${height})`)
        .call(d3.axisBottom(x).ticks(5));

    g.append("g").call(d3.axisLeft(y));

    const gradient = g.append("defs")
        .append("linearGradient")
        .attr("id", "line-gradient")
        .attr("gradientUnits", "userSpaceOnUse")
        .attr("x1", 0)
        .attr("y1", y(0))
        .attr("x2", 0)
        .attr("y2", y(d3.max(formattedData, d => d.value)));

    gradient.append("stop")
        .attr("offset", "0%")
        .attr("stop-color", "red");

    gradient.append("stop")
        .attr("offset", "50%")
        .attr("stop-color", "yellow");

    gradient.append("stop")
        .attr("offset", "100%")
        .attr("stop-color", "green");

    if (y.domain()[0] < 0 && y.domain()[1] > 0) {
        g.append("line")
            .attr("stroke", "#ccc")
            .attr("stroke-width", 1)
            .attr("x1", 0)
            .attr("y1", y(0))
            .attr("x2", width)
            .attr("y2", y(0));
    }

    g.append("path")
        .datum(formattedData)
        .attr("fill", "none")
        .attr("stroke", "url(#line-gradient)")
        .attr("stroke-width", 2)
        .attr("d", line);
};

onMounted(() => {
    drawChart();
    window.addEventListener('resize', drawChart);
});

watch(() => props.data, drawChart, { deep: true });
</script>
