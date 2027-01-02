@php
    $term = fn ($value) => str_ireplace(array_keys(__('pdf.terms')), array_values(__('pdf.terms')), (string) $value);
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Technical Specification Sheet</title>
    <style>
        @page {
            size: A4;
            margin: 1rem;
        }

        /* body {
            margin: 1rem;
            font-family: 'Poppins', Times, serif;
        } */



        @font-face {
            font-family: 'Poppins';
            src: url('storage/fonts/Poppins-Regular.woff2') format('woff2'),
                url('storage/fonts/Poppins-Regular.woff') format('woff');
            font-weight: 400;
            font-style: normal;
        }
 @font-face {
            font-family: 'seguiemj';
            src: url('storage/fonts/seguiemj.ttf'),
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Poppins';
            src: url('storage/fonts/Poppins-Medium.woff2') format('woff2'),
                url('storage/fonts/Poppins-Medium.woff') format('woff');
            font-weight: 500;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('storage/fonts/Poppins-Bold.woff2') format('woff2'),
                url('storage/fonts/Poppins-Bold.woff') format('woff');
            font-weight: 700;
            font-style: normal;
        }

        body {
            margin: 1rem;
            font-family: 'Poppins', Times, serif;
        }

        .poppins {
            font-family: 'Poppins';

        }
        
          .seguiemj {
            font-family: 'seguiemj' !important;

        }

        .bold {
            font-weight: 700;
        }

        /* body {
            margin: 1rem;
            font-family: 'Poppins';
        } */
    </style>
</head>

<body class="poppins" style="width: 720px; margin: 0.2rem auto;  line-height: 0.7rem;">

    <main style="padding: 0 15px; margin: 0.5rem auto;">
        <section
            style="border-bottom: 3px solid #41869F; padding-bottom: 0.5rem; text-align: center; white-space: nowrap;">
            <img src="assets/suction.jpeg" alt=""
                style="width: 33%; max-width: 100%; height: auto; display: inline-block; vertical-align: middle;">
            <img src="assets/six_circles.jpeg" alt=""
                style="width: 47%; max-width: 100%; height: auto; margin-left: 30px; display: inline-block; vertical-align: middle;">
            <img src="assets/optimum.jpeg" alt=""
                style="width: 10%; max-width: 30%; height: auto; margin-left: 1rem; display: inline-block; vertical-align: middle;">
        </section>
        <section>
            <section style="width: 100%; margin-bottom: -2rem;">
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: left;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem; ">
                        <li style="font-size: 13.5px; "><strong>{{ __('pdf.client') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.project') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.date') }}</strong>:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top; padding-left: 4.5em;  list-style: none;">
                        <li  style="font-size: 13px;" >{{ $data->client_name }}</li>
                        <li  style="font-size: 13px;">{{ $data->project_name }}</li>
                        <li  style="font-size: 13px;">{{ $data->date }}</li>

                    </ul>
                </div>
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: right;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; /*! margin-left: 3rem; */ margin-top: 1rem;">
                        <li style="font-size: 13.5px;">
                            <strong>{{ __('pdf.reference') }}</strong>:
                        </li>
                        <li style="font-size: 13.5px;">
                            <strong>{{ __('pdf.tag') }}</strong>:
                        </li>
                        <li style="font-size: 13.5px;">
                            <strong>{{ __('pdf.quantity') }}</strong>:
                        </li>
                        <li style="font-size: 13.5px;">
                            <strong>{{ __('pdf.product_code') }}</strong>:
                        </li>

                    </ul>
                    <ul
                        style="display: inline-block; vertical-align: top;  list-style: none;float: right;margin-top: 15px; margin-right: 105px;">
                        <li style="font-size: 13px;">{{ $data->product_model->modal_name }}</li>
                        <li style="font-size: 13px;">{{ $data->position }}</li>
                        <li style="font-size: 13px;">{{ $data->quantity }}</li>
                        <li style="font-size: 13px;">{{ $data->product_model->product_code }}</li>
                    </ul>
                </div>
                <div style="clear: both;"></div>
            </section>
            <section style="width: 100%; margin-top: -2rem; display: table;">
                <div style="width: 16%; display: table-cell; vertical-align: middle;">

                    <h5 style="color: #41869F; display: inline-block;">{{ __('pdf.fluid') }}</h5>

                </div>
                <div style="width: 84%; display: table-cell; vertical-align: middle;">
                    <div
                        style="width: 1rem; height: 1rem; background-color: #41869F; display: inline-block; transform: skew(-20deg); margin-left: 2rem;">
                    </div>
                    <hr style="width: 91%; border-top: 2px solid #41869F; display: inline-block; margin-left: -6px;">
                </div>
            </section>
        </section>
        <section style="margin-top: -1rem;">
            <section style="width: 100%; margin-bottom: -2rem;">
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: left;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem; ">
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.fluid') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.density') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.flow_rate') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.pressure_drop') }}</strong>:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top; padding: 0 23px;  list-style: none; ">
                        @if ($data->fluid_value == '998.23')
                        <li style="font-size: 13px;">{{ __('pdf.water') }}</li>
                    @elseif ($data->fluid_value == '1014')
                        <li style="font-size: 13px;"> Glycol 10%</li>
                    @elseif ($data->fluid_value == '1116')
                        <li style="font-size: 13px;">Glycol 20%</li>
                    @elseif ($data->fluid_value == '1101')
                        <li style="font-size: 13px;">Glycol 30%</li>
                    @elseif ($data->fluid_value == '1063')
                        <li style="font-size: 13px;">Glycol 40%</li>
                    @elseif ($data->fluid_value == '1079')
                        <li style="font-size: 13px;">Glycol 50%</li>
                    @endif
                    <li style="font-size: 13px;">{{ $data->fluid_value }} kg/m³</li>
                    <li style="font-size: 13px;">{{ $data->flow_rate }} m³/h</li>
                    @php
                    if (!function_exists('calculateResultPressure')) {
                        function calculateResultPressure($flowRate, $cvSingleLayer)
                        {
                            // Perform the calculation
                            $result = pow((1.167 * $flowRate) / $cvSingleLayer, 2);
                            // Round the result to 3 decimal places
                            $roundedResult = round($result, 3);
                            return $roundedResult;
                        }
                    }

                    if (!function_exists('calculateDeltaP')) {
                        function calculateDeltaP($mesh_flowRate, $cvSecondaryLayer) {
                            // Perform the calculation
                            $mesh_result = pow((1.167 * $mesh_flowRate) / $cvSecondaryLayer, 2);
                            $mesh_roundedResult = round($mesh_result, 3);
                            return $mesh_roundedResult;
                        }
                    }

                    // Example values for Result Pressure calculation
                    $flowRate = $data->flow_rate; // Replace this with the value entered in the form
                    $cvSingleLayer = $data->product_model->cv_single_layer; // Replace this with the value from the database

                    $result = calculateResultPressure($flowRate, $cvSingleLayer);

                    // Example values for DeltaP calculation
                    $mesh_flowRate = $data->flow_rate; // Replace this with the value entered in the form
                    $cvSecondaryLayer = $data->product_model->cv_secondary_layer; // Replace this with the value from the database

                    $deltaP = calculateDeltaP($mesh_flowRate, $cvSecondaryLayer);
                    @endphp


                    <li style="font-size: 13px;">{{ $result }} bar</li>
                    </ul>
                </div>
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: right;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; /*! margin-left: 3rem; */ margin-top: 1rem;">
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.fluid_type') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.temperature') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.max_pressure') }}</strong>:</li>

                    </ul>
                    <ul
                        style="display: inline-block; vertical-align: top;  list-style: none; float: right; margin-right: 75px;">
                        <li style="font-size: 13px;">{{ __('pdf.clear_liquid') }}</li>
                        <li style="font-size: 13px;">{{ $data->temperature }}</li>
                        <li style="font-size: 13px;">{{ $data->product_model->pressure }} bar</li>
                    </ul>
                </div>
                <div style="clear: both;"></div>
            </section>
            <section style="width: 100%; margin-top: 1rem; display: table;">
                <div style="width: 16%; display: table-cell; vertical-align: middle;">

                    <h5 style="color: #41869F; display: inline-block;">{{ __('pdf.materials') }}</h5>

                </div>
                <div style="width: 84%; display: table-cell; vertical-align: middle;">
                    <div
                        style="width: 1rem; height: 1rem; background-color: #41869F; display: inline-block; transform: skew(-20deg); margin-left: 2rem;">
                    </div>
                    <hr style="width: 91%; border-top: 2px solid #41869F; display: inline-block; margin-left: -6px;">
                </div>
            </section>


        </section>
        <section style="margin-top: -1rem;">
            <section style="width: 100%; margin-bottom: -2rem;">
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: left;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem; ">
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.body') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.cover') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.cover_bolt') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.cartridge') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.o_ring') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.support') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.orientation') }}</strong>:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top; padding: 0 41px;  list-style: none;">
                        <li style="font-size: 13px;">{{ $term($data->product_model->body_material) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->cover_material) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->cover_bolt_material) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->cartridge_material) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->o_ring_material) }}</li>
                        <li style="font-size: 13px;">{{ $data->product_model->supporting_bolt_size }}</li>
                        <li style="font-size: 13px;">{{ $term('Elbow 90°') }}</li>
                    </ul>
                </div>
                <div
                    style="width: 50%; display: inline-block; vertical-align: top; box-sizing: border-box; float: right;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; /*! margin-left: 3rem; */ margin-top: 1rem;">
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.suction_flange') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.discharge_flange') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.flange_type') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.pressure_port_count') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.pressure_port') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.drain') }}</strong>:</li>
                    </ul>
                    <ul
                        style="display: inline-block; vertical-align: top;  list-style: none;float: right; margin-right: 40px;">
                        <li style="font-size: 13px;">{{ $data->product_model->suction_flange }}</li>
                        <li style="font-size: 13px;">{{ $data->product_model->discharge_flange }}</li>
                        <li style="font-size: 13px;">{{ $data->product_model->flange_rating }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->no_pressure_ports) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->pressure_ports) }}</li>
                        <li style="font-size: 13px;">{{ $term($data->product_model->drain_plug) }}</li>
                    </ul>
                </div>
                <div style="clear: both;"></div>
            </section>

            <section style="width: 100%; margin-top: 1rem; display: table;">
                <div style="width: 16%; display: table-cell; vertical-align: middle;">

                    <h5 style="color: #41869F; display: inline-block;">{{ __('pdf.cartridge') }}</h5>

                </div>
                <div style="width: 84%; display: table-cell; vertical-align: middle;">
                    <div
                        style="width: 1rem; height: 1rem; background-color: #41869F; display: inline-block; transform: skew(-20deg); margin-left: 2rem;">
                    </div>
                    <hr style="width: 91%; border-top: 2px solid #41869F; display: inline-block; margin-left: -6px;">
                </div>
            </section>


        </section>
        <section style="margin-top: -1rem;">
            <section style="width: 100%;">
                <div style="width: 50%; display: inline-block; vertical-align: middle; float: left;">
                    <ul style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none;">
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.perforation') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.pitch') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.surface') }}</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.porosity') }}</strong>:</li>
                        <li style="font-size: 13.5px; font-family: 'seguiemj' !important;"><strong>{{ __('pdf.mesh_dp') }}</strong>:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top; list-style: none; margin-left: 0.5rem;">
                        <li  style="font-size: 13px;">{{ $data->product_model->perforation_d }} mm</li>
                        <li  style="font-size: 13px;">{{ $data->product_model->pitch_p }} mm</li>
                        <li  style="font-size: 13px;">{{ $data->product_model->surface }} cm²</li>
                        <li  style="font-size: 13px;">{{ $data->product_model->porous_ratio }} %</li>
                        <li  style="font-size: 13px;">{{ $deltaP }} bar</li>
                    </ul>
                    <br>
                    <small style="font-size: 12px; font-style:italic;">
                        ** {{ __('pdf.mesh_note') }}
                    </small>
                </div>
                <div style="width: 50%; display: inline-block; vertical-align: middle; float: right;">
                    <img src="assets/cycl.jpg" alt=""
                        style="width: 100%; max-width: 100%; height: auto; display: inline-block; vertical-align: top;">
                </div>
                <div style="clear: both;"></div>

            </section>
            <section style="width: 100%; margin-top: -1rem; display: table;">
                <div style="width: 16%; display: table-cell; vertical-align: middle;">

                    <h5 style="color: #41869F; display: inline-block;">{{ __('pdf.dimensions') }}</h5>

                </div>
                <div style="width: 84%; display: table-cell; vertical-align: middle;">
                    <div
                        style="width: 1rem; height: 1rem; background-color: #41869F; display: inline-block; transform: skew(-20deg); margin-left: 2rem;">
                    </div>
                    <hr style="width: 91%; border-top: 2px solid #41869F; display: inline-block; margin-left: -6px;">
                </div>
            </section>


        </section>
        <section style="margin-top: -1rem;">
            <section style="width: 100%;">
                <div style="width: 40%; display: inline-block; vertical-align: middle; float: left;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                        <li style="font-size: 13.5px;"><strong>A</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>B</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>C</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>D</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>E**</strong>:</li>
                        <li style="font-size: 13.5px;"><strong>{{ __('pdf.weight') }}</strong>:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top;  list-style: none; margin-left: 40px;">
                        <li style="font-size: 13px;">{{ $data->product_model->A }} mm</li>
                        <li style="font-size: 13px;">{{ $data->product_model->B }} mm</li>
                        <li style="font-size: 13px;">{{ $data->product_model->C }} mm</li>
                        <li style="font-size: 13px;">{{ $data->product_model->D }} mm</li>
                        <li style="font-size: 13px;">{{ $data->product_model->E }} kgf</li>
                        <li style="font-size: 13px;">{{ $data->product_model->weight }} kg</li>

                    </ul>

                </div>
                <div style="width: 60%; display: inline-block; vertical-align: middle; float: right;">
                    <img src="assets/machine1.jpg" alt=""
                        style="width: 93%; max-width: 100%; height: auto; display: inline-block; vertical-align: top;">
                </div>
                <div style="clear: both;"></div>

            </section>
            <small style="font-size: 12px; font-style:italic;">
                **{{ __('pdf.load_note') }}
            </small>
            <section style="width: 100%; display: table;">
                <div style="width: 16%; display: table-cell; vertical-align: middle;">

                    <h5 style="color: #41869F; display: inline-block;">{{ __('pdf.drawings') }}</h5>

                </div>
                <div style="width: 84%; display: table-cell; vertical-align: middle;">
                    <div
                        style="width: 1rem; height: 1rem; background-color: #41869F; display: inline-block; transform: skew(-20deg); margin-left: 2rem;">
                    </div>
                    <hr style="width: 91%; border-top: 2px solid #41869F; display: inline-block; margin-left: -6px;">
                </div>
            </section>


        </section>

        <section style="width: 100%;">
            <div style="width: 50%; display: inline-block; vertical-align: middle; float: left;">
                <p style="margin-bottom: 0; font-size: 12px;;">{{ __('pdf.drawings_intro') }}</p>
                <ul style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none;">
                    <li style="font-size: 12px; margin-right: 1rem;">2D <span>.dwg</span></li>
                    <li style="font-size: 12px; margin-right: 1rem;">3D <span>.step</span></li>
                    <li style="font-size: 12px;">Revit <span>.rfa</span></li>
                </ul>
            </div>
            <div style="width: 50%; display: inline-block; vertical-align: middle; float: right;">
                <div style="text-align: center;">
                    @foreach (array_keys($data->product_model?->cadFiles() ?? []) as $format)
                        <a href="{{ route('cad.download', ['id' => $data->id, 'format' => $format]) }}"
                           style="display: inline-block; background: #41869F; color: white; padding: 8px 16px; border-radius: 4px; font-size: 12px;"
                           target="_blank">
                            {{ __('pdf.download') }} .{{ $format }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div style="clear: both;"></div>

        </section>
        <section style="margin-top: 1.5rem;">
            <div style="text-align: start;">
                <small style="color: #999;  font-size: 10px;">{{ __('pdf.disclaimer') }}</small>
            </div>
            <div style="width: 100%; border-bottom: 1.5rem solid #41869F;"></div>
        </section>
    </main>
</body>

</html>
