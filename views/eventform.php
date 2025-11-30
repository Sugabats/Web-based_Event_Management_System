<link rel="stylesheet" href="<?php echo WEB_ROOT; ?>css/theme.css">

<div class="box box-primary">
  <div class="box-header with-border">
    <h3 class="box-title"><b>Book Event</b></h3>
  </div>

  <!-- form start -->
  <form id="bookingForm" role="form" action="<?php echo WEB_ROOT; ?>api/process.php?cmd=book" method="post">
    <div class="box-body">

      <!-- Name -->
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" class="form-control input-sm"
               placeholder="Enter full name" required minlength="2">
      </div>

      <!-- Address -->
      <div class="form-group">
        <label for="address">Address</label>
        <textarea name="address" id="address" class="form-control input-sm"
                  placeholder="Address" required minlength="10"></textarea>
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" name="phone" id="phone" class="form-control input-sm"
               placeholder="Phone number" pattern="[0-9]{7,15}" required
               title="Phone must be 7–15 digits">
      </div>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" name="email" id="email" class="form-control input-sm"
               placeholder="Enter email" required>
      </div>

      <!-- Reservation Date -->
      <div class="form-group">
        <label for="rdate">Reservation Date</label>
        <input type="date" name="rdate" id="rdate" class="form-control" required>
      </div>

      <!-- Reservation Time -->
      <div class="form-group">
        <label for="timeHour">Reservation Time</label>

        <div class="time-selects" style="display:flex; gap:.5rem; align-items:center; flex-wrap:wrap;">

          <!-- Hour -->
          <select id="timeHour" class="form-control" required aria-label="Hour">
            <option value="" disabled selected>Hour</option>
            <?php for ($i=1; $i<=12; $i++): ?>
              <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
            <?php endfor; ?>
          </select>

          <span>:</span>

          <!-- Minute -->
          <select id="timeMinute" class="form-control" required aria-label="Minute">
            <option value="" disabled selected>Minute</option>
            <?php for ($m=0; $m<60; $m+=5): ?>
              <option value="<?php echo str_pad($m, 2, "0", STR_PAD_LEFT); ?>">
                <?php echo str_pad($m, 2, "0", STR_PAD_LEFT); ?>
              </option>
            <?php endfor; ?>
          </select>

          <!-- AM/PM/Noon -->
          <select id="timePeriod" class="form-control" required aria-label="AM/PM/Noon">
            <option value="" disabled selected>am / pm / noon</option>
            <option value="AM">am</option>
            <option value="PM">pm</option>
            <option value="Noon">noon</option>
          </select>
        </div>

        <!-- Hidden computed start-time -->
      <input type="hidden" name="rtime" id="reservationTime">

      </div>

      <!-- Auto Computed End Time (5 hours) -->
      <div class="form-group">
        <label for="end_time">Event End Time</label>
        <input type="hidden" name="end_time" id="end_time" class="form-control input-sm" readonly>
      </div>

      <!-- Number of People -->
      <div class="form-group">
        <label for="ucount">No. of People</label>
        <input type="number" name="ucount" id="ucount" class="form-control input-sm"
               placeholder="Number of people" required min="1">
      </div>

      <!-- Event Type -->
      <div class="form-group">
        <label for="event_type">Event Type</label>
        <select name="event_type" id="event_type" class="form-control input-sm" required>
            <option value="Birthday">Birthday</option>
            <option value="Wedding">Wedding</option>
            <option value="Debut">Debut</option>
            <option value="Acquaintance">Acquaintance</option>
            <option value="Other">Other</option>
        </select>
      </div>
          
      <div class="form-group">
  <label class="col-sm-3 control-label">MC / Host</label>
  <div class="col-sm-9">
    <div class="radio">
      <label>
        <input type="radio" name="host_option" value="mamays">
        1. Request Host 
      </label>
    </div>
    <div class="radio">
      <label>
        <input type="radio" name="host_option" value="client">
        2. Provide Host
      </label>
    </div>
    
  </div>
</div>
      <!-- Main Dish -->
     <h4>Food Menu</h4>
<table id="food-menu" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Choose</th>
      <th>Food Item</th>
      <th>Category</th>
      <th>Price / Person (₱)</th>
      <th>Quantity</th>
      <th>Subtotal (₱)</th>
    </tr>
  </thead>
  <tbody>

    <!-- === CHICKEN (3) === -->
    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[garlic_chicken][selected]"
               data-price="120">
      </td>
      <td>
        Garlic Chicken
        <input type="hidden" name="food_items[garlic_chicken][name]" value="Garlic Chicken">
        <input type="hidden" name="food_items[garlic_chicken][category]" value="Chicken">
      </td>
      <td>Chicken</td>
      <td><span class="price">120</span></td>
      <td>
        <input type="number"
               name="food_items[garlic_chicken][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[fried_chicken][selected]"
               data-price="110">
      </td>
      <td>
        Fried Chicken
        <input type="hidden" name="food_items[fried_chicken][name]" value="Fried Chicken">
        <input type="hidden" name="food_items[fried_chicken][category]" value="Chicken">
      </td>
      <td>Chicken</td>
      <td><span class="price">110</span></td>
      <td>
        <input type="number"
               name="food_items[fried_chicken][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[honey_chicken][selected]"
               data-price="130">
      </td>
      <td>
        Honey Garlic Chicken
        <input type="hidden" name="food_items[honey_chicken][name]" value="Honey Garlic Chicken">
        <input type="hidden" name="food_items[honey_chicken][category]" value="Chicken">
      </td>
      <td>Chicken</td>
      <td><span class="price">130</span></td>
      <td>
        <input type="number"
               name="food_items[honey_chicken][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <!-- === PORK (3) === -->
    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[pork_adobo][selected]"
               data-price="115">
      </td>
      <td>
        Pork Adobo
        <input type="hidden" name="food_items[pork_adobo][name]" value="Pork Adobo">
        <input type="hidden" name="food_items[pork_adobo][category]" value="Pork">
      </td>
      <td>Pork</td>
      <td><span class="price">115</span></td>
      <td>
        <input type="number"
               name="food_items[pork_adobo][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[pork_bbq][selected]"
               data-price="100">
      </td>
      <td>
        Pork BBQ
        <input type="hidden" name="food_items[pork_bbq][name]" value="Pork BBQ">
        <input type="hidden" name="food_items[pork_bbq][category]" value="Pork">
      </td>
      <td>Pork</td>
      <td><span class="price">100</span></td>
      <td>
        <input type="number"
               name="food_items[pork_bbq][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[lechon_kawali][selected]"
               data-price="140">
      </td>
      <td>
        Lechon Kawali
        <input type="hidden" name="food_items[lechon_kawali][name]" value="Lechon Kawali">
        <input type="hidden" name="food_items[lechon_kawali][category]" value="Pork">
      </td>
      <td>Pork</td>
      <td><span class="price">140</span></td>
      <td>
        <input type="number"
               name="food_items[lechon_kawali][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <!-- === BEEF (3) === -->
    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[beef_cald][selected]"
               data-price="150">
      </td>
      <td>
        Beef Caldereta
        <input type="hidden" name="food_items[beef_cald][name]" value="Beef Caldereta">
        <input type="hidden" name="food_items[beef_cald][category]" value="Beef">
      </td>
      <td>Beef</td>
      <td><span class="price">150</span></td>
      <td>
        <input type="number"
               name="food_items[beef_cald][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[beef_steak][selected]"
               data-price="155">
      </td>
      <td>
        Beef Steak
        <input type="hidden" name="food_items[beef_steak][name]" value="Beef Steak">
        <input type="hidden" name="food_items[beef_steak][category]" value="Beef">
      </td>
      <td>Beef</td>
      <td><span class="price">155</span></td>
      <td>
        <input type="number"
               name="food_items[beef_steak][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[beef_kare][selected]"
               data-price="165">
      </td>
      <td>
        Beef Kare-Kare
        <input type="hidden" name="food_items[beef_kare][name]" value="Beef Kare-Kare">
        <input type="hidden" name="food_items[beef_kare][category]" value="Beef">
      </td>
      <td>Beef</td>
      <td><span class="price">165</span></td>
      <td>
        <input type="number"
               name="food_items[beef_kare][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <!-- === DESSERT (3) === -->
    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[leche_flan][selected]"
               data-price="60">
      </td>
      <td>
        Leche Flan
        <input type="hidden" name="food_items[leche_flan][name]" value="Leche Flan">
        <input type="hidden" name="food_items[leche_flan][category]" value="Dessert">
      </td>
      <td>Dessert</td>
      <td><span class="price">60</span></td>
      <td>
        <input type="number"
               name="food_items[leche_flan][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[fruit_salad][selected]"
               data-price="65">
      </td>
      <td>
        Fruit Salad
        <input type="hidden" name="food_items[fruit_salad][name]" value="Fruit Salad">
        <input type="hidden" name="food_items[fruit_salad][category]" value="Dessert">
      </td>
      <td>Dessert</td>
      <td><span class="price">65</span></td>
      <td>
        <input type="number"
               name="food_items[fruit_salad][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

    <tr>
      <td>
        <input type="checkbox"
               class="food-checkbox"
               name="food_items[buko_pandan][selected]"
               data-price="70">
      </td>
      <td>
        Buko Pandan
        <input type="hidden" name="food_items[buko_pandan][name]" value="Buko Pandan">
        <input type="hidden" name="food_items[buko_pandan][category]" value="Dessert">
      </td>
      <td>Dessert</td>
      <td><span class="price">70</span></td>
      <td>
        <input type="number"
               name="food_items[buko_pandan][qty]"
               class="qty-input form-control input-sm"
               min="1"
               value="1"
               disabled>
      </td>
      <td>₱ <span class="subtotal">0.00</span></td>
    </tr>

  </tbody>
</table>

<p class="text-right">
  <strong>Estimated Total Food Cost: ₱
    <span id="food-total">0.00</span>
  </strong>
</p>

<!-- This hidden field lets you also save the total in the DB -->
<input type="hidden" name="food_total" id="food-total-input" value="0.00">
    <!-- Submit -->
    <div class="box-footer">
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>

  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  function updateTotal() {
    var total = 0;
    document.querySelectorAll('#food-menu .subtotal').forEach(function (span) {
      var val = parseFloat(span.textContent) || 0;
      total += val;
    });
    document.getElementById('food-total').textContent = total.toFixed(2);
    var hidden = document.getElementById('food-total-input');
    if (hidden) hidden.value = total.toFixed(2);
  }

  document.querySelectorAll('#food-menu tbody tr').forEach(function (row) {
    var checkbox = row.querySelector('.food-checkbox');
    var qtyInput = row.querySelector('.qty-input');
    var subtotalSpan = row.querySelector('.subtotal');
    if (!checkbox || !qtyInput || !subtotalSpan) return;

    var price = parseFloat(checkbox.getAttribute('data-price')) || 0;

    function updateRow() {
      if (!checkbox.checked) {
        qtyInput.disabled = true;
        subtotalSpan.textContent = '0.00';
      } else {
        qtyInput.disabled = false;
        var qty = parseInt(qtyInput.value || '0', 10);
        if (isNaN(qty) || qty < 1) qty = 1;
        qtyInput.value = qty;
        var subtotal = price * qty;
        subtotalSpan.textContent = subtotal.toFixed(2);
      }
      updateTotal();
    }

    checkbox.addEventListener('change', updateRow);
    qtyInput.addEventListener('input', updateRow);

    // initialize
    updateRow();
  });

  updateTotal();
});
</script>


<!-- Reservation Time + End Time Logic -->
<script>
(function(){
  var hour   = document.getElementById('timeHour');
  var minute = document.getElementById('timeMinute');
  var period = document.getElementById('timePeriod');
  var hidden = document.getElementById('reservationTime');
  var endField = document.getElementById('end_time');

  function pad(n){ return String(n).padStart(2,'0'); }

  function compute(){
    var h = parseInt(hour.value, 10);
    var m = parseInt(minute.value, 10);
    var p = period.value;

    if (!h || Number.isNaN(m) || !p) return;

    var h24;
    if (p === 'Noon') h24 = 12;
    else if (p === 'AM') h24 = (h === 12 ? 0 : h);
    else h24 = (h === 12 ? 12 : h + 12);

    var rtime = pad(h24) + ":" + pad(m) + ":00";
    reservationTime.value = rtime;

    // AUTO ADD 5 HOURS
    var end = new Date("2000-01-01 " + rtime);
    end.setHours(end.getHours() + 5);
    var endFormatted =
        pad(end.getHours()) + ":" + pad(end.getMinutes()) + ":00";

    document.getElementById("end_time").value = endFormatted;
}

  period.addEventListener('change', function(){
    if (this.value === 'Noon') {
      minute.value = '00';
      minute.disabled = true;
    } else {
      minute.disabled = false;
    }
    compute();
  });

  hour.addEventListener('change', compute);
  minute.addEventListener('change', compute);

})();
</script>
