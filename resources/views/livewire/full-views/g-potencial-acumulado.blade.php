<div x-data="chartConfig" class="w-full px-2 py-2 md:px-4 lg:px-6" >
    <section class="mt-3 flex items-center w-full lg:flex-row  h-[84px] xl:h-[94px] bg-color-primary rounded-lg py-2 px-2 md:px-4 lg:px-6">        
        <h2 class="text-20px w-full uppercase text-font-color lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-kanit p-4 rounded-lg">
            gráfica de potencial acumulado
        </h2>
    </section>

    <section class="flex flex-col w-full h-[90%] mt-2 ">
        <div class="flex flex-col w-full mt-2 rounded-lg bg-color-primary xl:px-4 xl:py-2 lg:justify-end">
           
            <!-- selectores -->
            <div class="flex flex-col px-2 mx-auto mb-2 lg:flex-row lg:items-end lg:w-10/12">
                    <!-- area prod -->
                    <div class="flex items-end justify-between w-full p-2 lg:w-fit lg:justify-start">
                        <div class="flex w-fit">
                            <x-custom.select wire:model.change="areaProd" label="Área de producción">
                                @foreach ($tipoAreasProd as $tipoAreaProd)
                                    <option value="{{ $tipoAreaProd['value'] }}">{{ $tipoAreaProd['title'] }}</option>
                                @endforeach
                            </x-custom.select>
                        </div>

                        <!-- btn dark & expand -->
                        <div class="flex lg:hidden w-fit">
                            <x-button.fullViewDarkMode />
                        </div>
                    </div>
                    
                    <x-button.tipoFechaBtnBar :elementos="$tipoFechas" :elementoActivo="$period" 
                        nombreVariable="period" class="w-fit" 
                    />
                    
                    <x-button.tipoGraficoBtnBar :elementos="$tipoGraficos" :elementoActivo="$chartType" 
                        nombreVariable="chartType" class="w-fit" 
                    />

                    <!-- btn dark & expand -->
                    <div class="hidden p-2 lg:flex w-fit">
                        <x-button.fullViewDarkMode />
                    </div>
            </div> 
           
            
            <!-- grafica -->
            <div class="flex flex-col w-full min-h-[60vh]" wire:ignore>
                <div id="chartArea" class="w-full h-[400px] lg:h-[600px]"></div>
            </div>

        </div>    
    </section>
</div>

@script
<script>
    Alpine.data('chartConfig', () => ({
        init() {
            let chartArea = document.getElementById('chartArea');
            let myChart = echarts.init(chartArea, this.fullViewDarkMode && 'dark');
            
            let option = ({chartType, chartData}) => ({
                animation: false,
                backgroundColor: 'transparent',
                
                tooltip: {
                    trigger: 'axis',
                    showContent: false,
                    axisPointer: {
                        type: 'cross',
                        //axis: 'y',
                        // label: {
                        //     show:true, 
                        //     backgroundColor: '#4d4d4d',
                        //     formatter: (params) => {
                        //         return new Intl.NumberFormat('es-ES').format(params.value);
                        //     }
                        // }
                    },
                },

                xAxis: {
                    type: 'category',
                    axisTick: { alignWithLabel: true },
                    axisLabel: { margin: 15 },
                    axisPointer: {
                        label: { backgroundColor: '#4d4d4d'}
                    }
                },

                yAxis: {
                    type: 'value',
                    name: 'BND',
                    position: 'right',
                    alignTicks: true,
                    axisLine: { show: true },
                    axisLabel: { 
                        margin: 5,
                        showMaxLabel: true
                    },

                    axisPointer: {
                        snap: true,
                        label: {
                            backgroundColor: '#4d4d4d',
                            formatter: (params) => {
                                return new Intl.NumberFormat('es-ES').format(params.value);
                            }
                        }
                    },
                },

                series: {
                        type: chartType,
                        smooth:true,
                        symbolSize: 12,
                        lineStyle: { width: 6 },
                        label: {
                            show: true,
                            position: 'top',
                            formatter: (params) => {
                                return new Intl.NumberFormat('es-ES').format(params.value.y);
                            }
                        }
                },
                
                dataset: { source: chartData }
            });

            myChart.setOption(option({
                chartType: @js($chartType), 
                chartData: @js($chartData)
            }));
            // option && myChart.setOption(option);
            
            Livewire.on('refreshChart', (event) => { 
                myChart.dispose();
                myChart = echarts.init(chartArea, this.fullViewDarkMode ? 'dark' : null);
                myChart.setOption(option({
                    chartType: event.chartType, 
                    chartData: event.chartData
                }));
            });

            window.onresize = () => {
                if (myChart) {
                    myChart.resize();
                }
            };
        }      
    }));
</script>
@endscript