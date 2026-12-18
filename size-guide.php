<?php
require __DIR__ . '/includes/layout.php';
page_start('Size guide');
?>

    <section class="page-head">
      <div class="container">
        <p class="eyebrow">Find your fit</p>
        <h1>Size guide</h1>
        <p class="section-note">Measurements in inches, taken flat. Between two sizes? Size up.</p>
      </div>
    </section>

    <section class="size-guide">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-6">
            <h3 class="table-title">Apparel</h3>
            <div class="table-responsive">
              <table class="table size-table align-middle">
                <thead><tr><th scope="col">Size</th><th scope="col">Chest</th><th scope="col">Waist</th><th scope="col">Length</th></tr></thead>
                <tbody>
                  <tr><th scope="row">XS</th><td>33&ndash;35</td><td>27&ndash;29</td><td>26</td></tr>
                  <tr><th scope="row">S</th><td>35&ndash;37</td><td>29&ndash;31</td><td>27</td></tr>
                  <tr><th scope="row">M</th><td>38&ndash;40</td><td>32&ndash;34</td><td>28</td></tr>
                  <tr><th scope="row">L</th><td>41&ndash;43</td><td>35&ndash;37</td><td>29</td></tr>
                  <tr><th scope="row">XL</th><td>44&ndash;46</td><td>38&ndash;40</td><td>30</td></tr>
                  <tr><th scope="row">XXL</th><td>47&ndash;49</td><td>41&ndash;43</td><td>31</td></tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-lg-6">
            <h3 class="table-title">Footwear</h3>
            <div class="table-responsive">
              <table class="table size-table align-middle">
                <thead><tr><th scope="col">EU</th><th scope="col">US Men</th><th scope="col">US Women</th><th scope="col">Foot length (cm)</th></tr></thead>
                <tbody>
                  <tr><th scope="row">39</th><td>6.5</td><td>8</td><td>24.5</td></tr>
                  <tr><th scope="row">40</th><td>7</td><td>8.5</td><td>25.0</td></tr>
                  <tr><th scope="row">41</th><td>8</td><td>9.5</td><td>25.8</td></tr>
                  <tr><th scope="row">42</th><td>8.5</td><td>10</td><td>26.5</td></tr>
                  <tr><th scope="row">43</th><td>9.5</td><td>11</td><td>27.2</td></tr>
                  <tr><th scope="row">44</th><td>10</td><td>11.5</td><td>28.0</td></tr>
                  <tr><th scope="row">45</th><td>11</td><td>12.5</td><td>28.8</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="size-tips">
          <p><strong>How to measure:</strong> chest around the fullest point, waist at the narrowest point, foot length from heel to longest toe while standing. If you are between sizes, take the larger one for training gear and the smaller one for race-day shoes.</p>
        </div>
      </div>
    </section>

<?php
page_end();
