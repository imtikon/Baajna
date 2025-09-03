<script type="text/javascript">

    /* ************************************ prepare all chart data ***************************** */
    function setChartData() {
        $.ajax({
            url: "<?php echo site_url('Pages/ajax_get_dashboard_data'); ?>",
            type: 'POST',
            async: true,
            dataType: "json",
            success: function (data) {
                get_dh_or_lh_history_chart(data);
                get_top_chart(data);
                get_revenue_chart();
            }
        });
    }

    /* ************************************ START BAR GRAPH FOR DOWNLOAD OR LISTEN BUSINESS ***************************** */
    function get_dh_or_lh_history_chart(data)
    {
        var chart;
        Highcharts.setOptions({
            lang: {
                numericSymbols: null,
                noData: "There is No data to display for selected Period"
            }
        });
        chart = new Highcharts.Chart({
            chart: {
                renderTo: 'barChart',
                type: 'column'
            },
            title: {
                text: data.download_or_listen_graph_title,
                x: -20 //center
            },
            loading: {
                hideDuration: 1000,
                showDuration: 1000,
                labelStyle: {"fontWeight": "bold", "position": "relative", "top": "45%"},
                style: {"position": "absolute", "backgroundColor": "#ffffff", "opacity": 0.5, "textAlign": "center"}
            },
            xAxis: {
                categories: ["DATE"],
                crosshair: true
            },
            yAxis: {
                //min: 0,
                title: {
                    text: '<?php echo isset($y_axis_title) ? $y_axis_title : "" ?>'
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.y}</b><br/>',
                shared: false
            },
            plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                },
                showInLegend: true,
                series: {
                    //pointWidth: 50,
                    groupPadding: 0
                }
            },
            series: data.download_or_listen_graph_data,
            responsive: {
                rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
            }
        });
    }
    /* ************************************ END BAR GRAPH FOR DOWNLOAD OR LISTEN BUSINESS ***************************** */


    /* ************************************ START PIE GRAPH FOR TOP ALBUM SONG ARTIST BUSINESS ***************************** */
    function get_top_chart(top_chart_data)
    {
        var chart;
        chart = // Build the chart
                Highcharts.chart({
                    chart: {
                        renderTo: 'top_graph',
                        options3d: {
                            enabled: true,
                            alpha: 45,
                            beta: 0
                        },
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: top_chart_data.top_graph_title
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.y}</b><br/>'
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            depth: 35,
                            dataLabels: {
                                enabled: true,
                                format: '{point.name}'
                            }
                        }
                    },
                    series: [{
                            name: 'Total Listen & Download',
                            colorByPoint: true,
                            data: top_chart_data.top_graph_data
                        }],
                    responsive: {
                        rules: [{
                                condition: {
                                    maxWidth: 500
                                },
                                chartOptions: {
                                    legend: {
                                        align: 'center',
                                        verticalAlign: 'bottom',
                                        layout: 'horizontal'
                                    },
                                    yAxis: {
                                        labels: {
                                            align: 'left',
                                            x: 0,
                                            y: -5
                                        },
                                        title: {
                                            text: null
                                        }
                                    },
                                    subtitle: {
                                        text: null
                                    },
                                    credits: {
                                        enabled: false
                                    }
                                }
                            }]
                    }
                });
    }
    /* ************************************ END PIE GRAPH FOR TOP ALBUM SONG ARTIST BUSINESS ***************************** */

    /* ************************************ START LINE GRAPH FOR REVENUE BUSINESS ***************************** */
    function get_revenue_chart()
    {
        var chart;
        chart = Highcharts.chart({
            chart: {
                renderTo: 'revenue-chart',
                type: 'line'
            },
            title: {
                text: 'Monthly Average Temperature'
            },
            subtitle: {
                text: 'Source: WorldClimate.com'
            },
            xAxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },
            yAxis: {
                title: {
                    text: 'Temperature (°C)'
                }
            },
            plotOptions: {
                line: {
                    dataLabels: {
                        enabled: true
                    },
                    enableMouseTracking: false
                }
            },
            series: [{
                    name: 'Tokyo',
                    data: [7.0, 6.9, 9.5, 14.5, 18.4, 21.5, 25.2, 26.5, 23.3, 18.3, 13.9, 9.6]
                }, {
                    name: 'London',
                    data: [3.9, 4.2, 5.7, 8.5, 11.9, 15.2, 17.0, 16.6, 14.2, 10.3, 6.6, 4.8]
                }],
            responsive: {
                rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
            }
        });
















    }
    /* ************************************ END LINE GRAPH FOR REVENUE BUSINESS ***************************** */

    $(document).ready(function () {

        /* Load All chart Data on Body start */
        setChartData();

        /* Get The Data of Listen history or Download history*/
        $("#listen_history,#download_history").click(function () {
            var value = $(this).data("value");
            if (value.length > 0)
            {
                $.ajax({
                    url: "<?php echo site_url('Pages/ajax_get_dh_or_lh_history'); ?>",
                    type: "POST",
                    async: true,
                    dataType: "json",
                    data: {param: value},
                    success: function (data)
                    {
                        get_dh_or_lh_history_chart(data);
                    }
                });
            }
        });

        /* Get The Data Of top album or artist or song history*/
        $("#top_song,#top_artist,#top_album").click(function () {
            var value = $(this).data("value");
            if (value.length > 0)
            {
                $.ajax({
                    url: "<?php echo site_url('Pages/ajax_get_top_graph_data'); ?>",
                    type: "POST",
                    async: true,
                    dataType: "json",
                    data: {param: value},
                    success: function (data)
                    {
                        get_top_chart(data);
                    }
                });
            }
        });

    });
</script>

<!-- ************************************ START COUNTING NO OF ALBUM, ARTIST, SONG, GENRE FOR DASHBOARD *****************************  -->
<div class="row">
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-aqua">
            <div class="inner">
                <h3><?php echo isset($total_album) ? $total_album : 0; ?></h3>

                <p>Album</p>
            </div>
            <div class="icon">
                <i class="ion-ios-albums"></i>
            </div>
            <a href="<?php echo site_url('Album'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-green">
            <div class="inner">
                <h3><?php echo isset($total_artist) ? $total_artist : 0; ?></h3>

                <p>Artist</p>
            </div>
            <div class="icon">
                <i class="ion ion-mic-c"></i>
            </div>
            <a href="<?php echo site_url('Artist'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-yellow">
            <div class="inner">
                <h3><?php echo isset($total_song) ? $total_song : 0; ?></h3>

                <p>Songs</p>
            </div>
            <div class="icon">
                <i class="ion ion-music-note"></i>
            </div>
            <a href="<?php echo site_url('Song'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box bg-red">
            <div class="inner">
                <h3><?php echo isset($total_genre) ? $total_genre : 0; ?></h3>

                <p>Genre & Moods</p>
            </div>
            <div class="icon">
                <i class="ion ion-ios-musical-note"></i>
            </div>
            <a href="<?php echo site_url('Genre'); ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
</div>
<!-- /.row -->

<!-- ************************************ END COUNTING NO OF ALBUM, ARTIST, SONG, GENRE FOR DASHBOARD *****************************  -->

<!-- ************************************ START LINE GRAPH FOR REVENUE BUSINESS *****************************  -->
<div class="row">
    <section class="col-lg-12 connectedSortable">

        <!-- Custom tabs (Charts with tabs)-->
        <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-right">
                <li class="active"><a href="#revenue-chart" data-toggle="tab">ANDROID</a></li>
                <li><a href="#revenue-chart" data-toggle="tab">IOS</a></li>
                <li class="pull-left header"><i class="fa fa-inbox"></i> REVENUE</li>
            </ul>
            <div class="tab-content no-padding">
                <!-- Morris chart - Sales -->
                <div class="chart tab-pane active" id="revenue-chart" style="position: relative; "></div>
            </div>
        </div>
        <!-- /.nav-tabs-custom -->
    </section>
</div>
<!-- ************************************ END LINE GRAPH FOR REVENUE BUSINESS *****************************  -->


<!-- ********************************* START BAR GRAPH FOR DOWNLOAD OR LISTEN BUSINESS **************************  -->
<div class="row">
    <section class="col-lg-12 connectedSortable">
        <!-- Custom tabs (Charts with tabs)-->
        <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-right">
                <li><a href="#barChart" data-toggle="tab" data-value="dh" id="download_history">DOWNLOAD</a></li>
                <li class="active"><a href="#barChart" data-toggle="tab" data-value="lh" id="listen_history">LISTEN</a></li>
                <li class="pull-left header"><i class="fa fa-inbox"></i> HISTORY</li>
            </ul>
            <div class="tab-content no-padding">
                <!-- Morris chart - Sales -->
                <div class="chart tab-pane active" id="barChart" style="position: relative; "></div>
            </div>
        </div>
        <!-- /.nav-tabs-custom -->
    </section>
</div>

<!-- ************************************ END BAR GRAPH FOR DOWNLOAD OR LISTEN BUSINESS *****************************  -->


<!-- ************************************ START PIE GRAPH FOR TOP BUSINESS *****************************  -->
<div class="row">
    <section class="col-lg-12 connectedSortable">
        <!-- Custom tabs (Charts with tabs)-->
        <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-right">
                <li><a href="#top_graph" data-toggle="tab" data-value="AR" id="top_artist">TOP ARTIST</a></li>
                <li><a href="#top_graph" data-toggle="tab" data-value="AL" id="top_album">TOP ALBUM</a></li>
                <li class="active"><a href="#top_graph" data-toggle="tab" data-value="S" id="top_song">TOP SONG</a></li>
                <li class="pull-left header"><i class="fa fa-inbox"></i> TOP</li>
            </ul>
            <div class="tab-content no-padding">
                <!-- Morris chart - Sales -->
                <div class="chart tab-pane active" id="top_graph" style="position: relative; "></div>
            </div>
        </div>
        <!-- /.nav-tabs-custom -->
    </section>
</div>

<!-- ************************************ END PIE GRAPH FOR TOP BUSINESS *****************************  -->