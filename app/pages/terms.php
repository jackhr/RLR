<?php
$titleSuffix = 'Terms & Conditions';
$page = 'terms';
$styles = ['terms'];
$description = 'Rental terms and conditions, Collision Damage Waiver (CDW) and insurance rates for RL Rentals (Antigua).';

// Antigua & Barbuda Sales Tax rate applied on top of quoted rates.
$abst_rate = 17;

// Daily Collision Damage Waiver rate and maximum deductible (excess) per vehicle, in USD.
$insurance_rates = [
    ["vehicle" => "Toyota Yaris",    "cdw" => 10, "excess" => 1500],
    ["vehicle" => "Toyota Corolla",  "cdw" => 12, "excess" => 1500],
    ["vehicle" => "Toyota Raize",    "cdw" => 12, "excess" => 1500],
    ["vehicle" => "Kia Seltos",      "cdw" => 15, "excess" => 2500],
    ["vehicle" => "Kia Sportage",    "cdw" => 15, "excess" => 2500],
    ["vehicle" => "Hyundai Tucson",  "cdw" => 15, "excess" => 2500],
    ["vehicle" => "Toyota Rav4",     "cdw" => 15, "excess" => 2500],
    ["vehicle" => "Jeep Wrangler",   "cdw" => 20, "excess" => 3000],
    ["vehicle" => "Ford Bronco",     "cdw" => 25, "excess" => 3000],
    ["vehicle" => "Toyota Prado",    "cdw" => 25, "excess" => 3000],
];
include __DIR__ . '/../partials/header.php';
?>

<section class="general-header">
    <h1>Terms &amp; Conditions</h1>
</section>

<section id="terms-section">
    <div class="inner">

        <nav id="terms-nav">
            <a href="#required-for-rental">Required for Rental</a>
            <a href="#rental-conditions">Rental Conditions</a>
            <a href="#collision-damage-waiver">Collision Damage Waiver</a>
            <a href="#insurance-rates">Insurance Rates &amp; Excess</a>
            <a href="#in-an-accident">In an Accident</a>
        </nav>

        <div class="terms-block" id="required-for-rental">
            <h2>Required for Rental</h2>
            <ul>
                <li>Original valid driver&rsquo;s license from country of issue.</li>
                <li>Cost of rental &mdash; payable by credit card (VISA, AMEX or MasterCard accepted) or cash with a deposit.</li>
                <li>Optional Collision Damage Waiver (CDW).</li>
                <li>Local driver&rsquo;s permit &mdash; mandatory.</li>
                <li>Any other additional charges.</li>
            </ul>
        </div>

        <div class="terms-block" id="rental-conditions">
            <h2>Rental Conditions</h2>

            <h3>Drivers</h3>
            <p>The hirer/driver must be over 21 years of age and have held a driver&rsquo;s license for no less than two years.</p>

            <h3>Permits</h3>
            <p>A local permit for Antigua &amp; Barbuda is required by law; this can be issued by our representative. Please note that your original driver&rsquo;s license from your country of issue must be presented at the time of the rental.</p>

            <h3>Insurance</h3>
            <p>All vehicles are covered by <b>State Insurance Company Ltd.</b>, including US$740,740.74 (EC$2,000,000.00) liability for third party personal injury coverage.</p>
            <p>Extra protection &mdash; the Collision Damage Waiver &mdash; is available and recommended. See <a href="#collision-damage-waiver">Collision Damage Waiver</a> below for full details, and <a href="#insurance-rates">Insurance Rates &amp; Excess</a> for the rate and maximum deductible that applies to each vehicle.</p>

            <h3>Delivery</h3>
            <p>Delivery is free of charge to guests&rsquo; hotels in Antigua and Barbuda.</p>

            <h3>Fuel Charges</h3>
            <p>All vehicles are provided with a <b>FULL</b> tank of fuel upon delivery and <b>MUST</b> be returned <b>FULL</b>.</p>

            <h3>Taxes &amp; Other Charges</h3>
            <p>Quoted rental rates are exclusive of tax. <b>Antigua &amp; Barbuda Sales Tax (ABST) at <?= e($abst_rate) ?>% is added to the final cost of your booking.</b></p>
            <p>There are no other additional charges beyond those set out in these terms and in your rental agreement.</p>

            <h3>Payment</h3>
            <p>All payments are made at pickup. We accept cash and major credit cards &mdash; VISA, AMEX and MasterCard.</p>

            <h3>Cancellation Policy</h3>
            <p>There is no charge to cancel your reservation. Simply request to have the booking cancelled and it will be cancelled at no charge.</p>
        </div>

        <div class="terms-block" id="collision-damage-waiver">
            <h2>Collision Damage Waiver</h2>
            <p>The optional Collision Damage Waiver (CDW) is available and is recommended.</p>
            <p><b>If CDW is declined</b>, the hirer accepts full responsibility up to present market value for loss of or damage to the vehicle caused by accident, fire or theft, regardless of who is at fault.</p>
            <p><b>If CDW is accepted</b>, responsibility for damages will not exceed the maximum deductible for the vehicle class &mdash; USD$1,500.00, $2,500.00 or $3,000.00 &mdash; providing the vehicle is operated in accordance with all conditions of our contract.</p>
            <p>CDW does <b>not</b> cover damage to tires or rims, damaged or lost keys, cigarette burns to upholstery, or any damage that falls below the deductible amount stated above.</p>
            <p>CDW is charged per day at USD$10.00, $12.00, $15.00, $20.00 or $25.00 depending on the vehicle class. See the table below for the rate and deductible that applies to each vehicle.</p>
        </div>

        <div class="terms-block" id="insurance-rates">
            <h2>Insurance Rates &amp; Excess</h2>
            <p>All amounts in USD. The excess is the maximum you are responsible for when CDW is accepted.</p>
            <div class="terms-table-scroll">
                <table class="terms-table">
                    <thead>
                        <tr>
                            <th scope="col">Vehicle</th>
                            <th scope="col">CDW per day</th>
                            <th scope="col">Excess (deductible)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($insurance_rates as $rate) { ?>
                            <tr>
                                <td><?= e($rate['vehicle']) ?></td>
                                <td>USD$<?= e(number_format($rate['cdw'], 2)) ?></td>
                                <td>USD$<?= e(number_format($rate['excess'], 2)) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="terms-block" id="in-an-accident">
            <h2>In the Event of an Accident</h2>
            <div class="terms-callout">
                <p>Call RL Rentals (Antigua) immediately on <a href="tel:+1 (268) 720-4581">+1 (268) 720-4581</a>. The law requires that all accidents be reported within 24 hours. <b>Do not admit any liability.</b></p>
                <ul>
                    <li><span>Emergency Services</span><a href="tel:999">999</a> / <a href="tel:911">911</a></li>
                    <li><span>Fire Service</span><a href="tel:4620044">462-0044</a></li>
                    <li><span>Ambulance &amp; Hospital</span><a href="tel:4620251">462-0251</a></li>
                    <li><span>Police Emergencies</span><a href="tel:4620125">462-0125</a></li>
                </ul>
            </div>
            <p>All vehicles are covered by <b>State Insurance Company Ltd.</b></p>
        </div>

    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
