<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Technical Specification Sheet</title>
</head>

<body style="width: 800px; margin: 0 auto; font-family: 'Poppins', Times, serif;">
    <main style="padding: 0 15px; margin: 3rem auto;">
        <section style="border-bottom: 3px solid #41869F; padding-bottom: 1.5rem;">
            <img src="assets/suction.jpeg" alt="" style="width: 33%; max-width: 100%; height: auto;">
            <img src="assets/six_circles.jpeg" alt="" style="width: 33%; max-width: 100%; height: auto;">
            <img src="assets/optimum.jpeg" alt=""
                style="width: 8%; max-width: 30%; height: auto; margin-left: 3rem;">
        </section>
        <section style="margin-top: 1rem;">
            <section style="width: 100%;">
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                    <li style="font-weight: bold;">Client:</li>
                    <li style="font-weight: bold;">Project:</li>
                    <li style="font-weight: bold;">Date:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    <li>{{ $data->client_name }}</li>
                    <li>{{ $data->project_name }}</li>
                    <li>{{ $data->date }}</li>

                </ul>
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-left: 3rem; margin-top: 1rem;">
                    <li style="font-weight: bold;">Model:</li>
                    <li style="font-weight: bold;">Position:</li>
                    <li style="font-weight: bold;">Quantity:</li>
                    <li style="font-weight: bold;">Product code:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    <li>{{ $data->product_model->modal_name }}</li>
                    <li>{{ $data->position }}</li>
                    <li>{{ $data->quantity }}</li>
                    <li>{{ $data->product_model->product_code }}</li>
                </ul>
                <h5 style="color: #41869F; margin-top: 1rem;">Fluid</h5>
                <hr style="width: 85%; margin-top: 0; border: none; border-top: 2px solid #41869F;">
            </section>
        </section>
        <section style="margin-top: 1rem;">
            <section style="width: 100%;">
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                    <li style="font-weight: bold;">Type:</li>
                    <li style="font-weight: bold;">Density @ 20°C:</li>
                    <li style="font-weight: bold;">Flow rate:</li>
                    <li style="font-weight: bold;">Pressure drop:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    @if ($data->fluid_value == '998.23')
                        <li>Water</li>
                    @elseif ($data->fluid_value == '1014')
                        <li> Glycol 10%</li>
                    @elseif ($data->fluid_value == '1116')
                        <li>Glycol 20%</li>
                    @elseif ($data->fluid_value == '1101')
                        <li>Glycol 30%</li>
                    @elseif ($data->fluid_value == '1063')
                        <li>Glycol 40%</li>
                    @elseif ($data->fluid_value == '1079')
                        <li>Glycol 50%</li>
                    @endif
                    <li>{{ $data->fluid_value }} kg/m³</li>
                    <li>{{ $data->flow_rate }} m³/h</li>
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


                    <li>{{ $result }} bar</li>
                </ul>
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-left: 3rem; margin-top: 1rem;">
                    <li style="font-weight: bold;">Fluid Type:</li>
                    <li style="font-weight: bold;">Temperature:</li>
                    <li style="font-weight: bold;">Service Pressure:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    <li>Clean no solid</li>
                    <li>{{ $data->temperature }}</li>
                    <li>{{ $data->product_model->pressure }} bar</li>
                </ul>
                <h5 style="color: #41869F; margin-top: 1rem;">Material</h5>
                <hr style="width: 85%; margin-top: 0; border: none; border-top: 2px solid #41869F;">
            </section>
        </section>
        <section style="margin-top: 1rem;">
            <section style="width: 100%;">
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                    <li style="font-weight: bold;">Body:</li>
                    <li style="font-weight: bold;">Cover:</li>
                    <li style="font-weight: bold;">Cover bolt:</li>
                    <li style="font-weight: bold;">Cartridge:</li>
                    <li style="font-weight: bold;">O-ring:</li>
                    <li style="font-weight: bold;">Support Bolt:</li>
                    <li style="font-weight: bold;">Orientation:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    <li>{{ $data->product_model->body_material }}</li>
                    <li>{{ $data->product_model->cover_material }}</li>
                    <li>{{ $data->product_model->cover_bolt_material }}</li>
                    <li>{{ $data->product_model->cartridge_material }}</li>
                    <li>{{ $data->product_model->o_ring_material }}</li>
                    <li>{{ $data->product_model->supporting_bolt_size }}</li>
                    <li>Elbow 90°</li>
                </ul>
                <ul
                    style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-left: 3rem; margin-top: 1rem;">
                    <li style="font-weight: bold;">Suction flange size:</li>
                    <li style="font-weight: bold;">Discharge flange size:</li>
                    <li style="font-weight: bold;">Flange rating:</li>
                    <li style="font-weight: bold;">N' pressure ports:</li>
                    <li style="font-weight: bold;">Pressure ports:</li>
                    <li style="font-weight: bold;">Drain plugFlushing:</li>
                </ul>
                <ul style="display: inline-block; vertical-align: top;">
                    <li>{{ $data->product_model->suction_flange }}</li>
                    <li>{{ $data->product_model->discharge_flange }}</li>
                    <li>{{ $data->product_model->flange_rating }}</li>
                    <li>{{ $data->product_model->no_pressure_ports }}</li>
                    <li>{{ $data->product_model->pressure_ports }}</li>
                    <li>{{ $data->product_model->drain_plug }}</li>
                </ul>
                <h5 style="color: #41869F; margin-top: 1rem;">Inner Cartridge</h5>
                <hr style="width: 85%; margin-top:
0; border: none; border-top: 2px solid #41869F;">
            </section>
        </section>
        <section style="margin-top: 1rem;">
            <section style="width: 100%;">
                <div style="display: inline-block; vertical-align: top;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                        <li style="font-weight: bold;">Perforation (D):</li>
                        <li style="font-weight: bold;">Pitch (P):</li>
                        <li style="font-weight: bold;">Surface:</li>
                        <li style="font-weight: bold;">Porosity:</li>
                        <li style="font-weight: bold;">△P (mesh 1mm)**:</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top;">
                        <li>{{ $data->product_model->perforation_d }} mm</li>
                        <li>{{ $data->product_model->pitch_d }} mm</li>
                        <li>{{ $data->product_model->surface }} cm²</li>
                        <li>{{ $data->product_model->porous_ratio }}</li>




                        <li>{{ $deltaP }} bar</li>

                    </ul>
                    <h5 style=" margin-top: 0.5rem;">** Overscreen mesh is an option not
                        included as standard</h5>

                </div>

                <img src="assets/fold grill.jpeg" alt=""
                    style="width: 20%; max-width: 100%; height: auto; display: inline-block; vertical-align: top;">
                <img src="assets/cycle.jpeg" alt="" style="width: 27%; max-width: 100%; height: auto;">
            </section>
        </section>
        <section style="margin-top: 1rem;">
            <section style="width: 100%;">
                <h5 style="color: #41869F;">Dimensions</h5>
                <hr style="width: 85%; margin-top: 0; border: none; border-top: 2px solid #41869F;">
                <div style="display: inline-block; vertical-align: top;">
                    <ul
                        style="display: inline-block; vertical-align: top; padding-left: 0; list-style: none; margin-right: 2rem;">
                        <li style="font-weight: bold;">A</li>
                        <li style="font-weight: bold;">B</li>
                        <li style="font-weight: bold;">C</li>
                        <li style="font-weight: bold;">D</li>
                        <li style="font-weight: bold;">E**</li>
                        <li style="font-weight: bold;">Weight</li>
                    </ul>
                    <ul style="display: inline-block; vertical-align: top;">
                        <li>{{ $data->product_model->A }} mm</li>
                        <li>{{ $data->product_model->B }} mm</li>
                        <li>{{ $data->product_model->C }} mm</li>
                        <li>{{ $data->product_model->D }} mm</li>
                        <li>{{ $data->product_model->E }} kgf</li>
                        <li>{{ $data->product_model->weight }} kg</li>
                    </ul>
                </div>


                <img src="assets/machine_simple.jpeg" alt="" style="width: 27%; max-width: 100%; height: auto;">

                <img src="assets/machine_simple.jpeg" alt=""
                    style="width: 25%; max-width: 100%; height: auto; display: inline-block; vertical-align: top;">

                <div style="position: relative; margin-top: 1rem;">
                    <div
                        style="background-color: #41869F; color: white; border: 1px solid black; text-align: center; padding: 1.2rem 1.7rem; position: absolute; right: 0; bottom: -5rem;">
                        Drag plug</div>
                    <div
                        style="background-color: #41869F; color: white; border: 1px solid black; text-align: center; padding: 1.2rem 1.7rem; position: absolute; bottom: -5rem; right: 20%; z-index: 3;">
                        Support bolt</div>
                    <div
                        style="background-color: #41869F; color: white; border: 1px solid black; text-align: center; padding: 1.2rem 1.7rem; position: absolute; bottom: -5rem; left: 26%; z-index: 3;">
                        Maintenance area</div>
                </div>
                <div style="margin-top: 7rem; text-align: center;">
                    <small style="color: #999;">**Load bearing admissible on the component in Kg Force</small>
                </div>
            </section>
        </section>
        <section style="margin-top: 1rem;">
            <h5 style="color: #41869F; margin-bottom: 0;">Drawings</h5>
            <hr style="width: 85%; margin-top: 0; border: none; border-top: 2px solid #41869F;">
            <p style="margin-bottom: 0;">All our drawings are available in following formats:</p>
            <div style="text-align: center;">
                <div style="display: inline-block; vertical-align: top;">
                    <span style="font-weight: bold;">2D</span><br>
                    <span>.dwg</span>
                </div>
                <div style="display: inline-block; vertical-align: top; margin-left: 2rem;">
                    <span style="font-weight: bold;">3D</span><br>
                    <span>.step</span>
                </div>
                <div style="display: inline-block; vertical-align: top; margin-left: 2rem;">
                    <span style="font-weight: bold;">(Revit) 3D</span><br>
                    <span>.rfa</span>
                </div>
            </div>
        </section>
        <section style="margin-top: 3rem;">
            <div style="text-align: center;">
                <small style="color: #999;">All formations provided in this document is for information purposes and
                    can be subject to modification without prior warning.</small>
            </div>
            <div style="width: 100%; border-bottom: 1.5rem solid #41869F;"></div>
        </section>
    </main>
</body>

</html>
