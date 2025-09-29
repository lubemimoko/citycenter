<form id="bookingForm" onsubmit="submitStudent(event, 'bookingForm', 'booking' )">
    <div class="row">
        <div class="col-md-4">
            <div class="book_tabel_item">
                <div class="form-group">
                    <div class='input-group date'>
                        <input type='text' class="form-control" required placeholder="Full Name" id="Full Name" name="Full Name"/>
                        <span class="input-group-addon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class='input-group date'>
                        <input type='text' class="form-control" required placeholder="Phone Number" id="Phone Number" name="Phone Number"/>
                        <span class="input-group-addon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </span>
                    </div>
                    
                </div>
                <div class="form-group">
                <div class='input-group date' id='datetimepicker11'>
                    <input type='text' class="form-control" required placeholder="Arrival Date" id="Arrival Date" name="Arrival Date"/>
                    <span class="input-group-addon">
                        <i class="fa fa-calendar" aria-hidden="true"></i>
                    </span>
                </div>
                </div>
            
            </div>
        </div>
        <div class="col-md-4">
            <div class="book_tabel_item">
                <div class="form-group">
                    <div class='input-group date' id='datetimepicker1'>
                        <input type='text' class="form-control" required placeholder="Departure Date" id="Departure Date" name="Departure Date"/>
                        <span class="input-group-addon">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </span>
                    </div>
                    
                </div>
                <div class="input-group">
                    <select class="wide" id="Adult" name="Adult">
                        <option data-display="Adult">Adult</option>
                        <option value="Old">Old</option>
                        <option value="Younger">Younger</option>
                        <option value="Potato">Potato</option>
                    </select>
                </div>
                <div class="input-group">
                    <select class="wide" id="Child" name="Child">
                        <option data-display="Child">Child</option>
                        <option value="Child">Child</option>
                        <option value="Baby">Baby</option>
                        <option value="Child">Child</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="book_tabel_item">
                <div class="input-group">
                    <select class="wide" required id="Number of Rooms" name="Number of Rooms">
                        <option data-display="Number of Rooms">Number of Rooms</option>
                        <option value="1">Room 01</option>
                        <option value="2">Room 02</option>
                        <option value="3">Room 03</option>
                    </select>
                </div>
                <input type="submit" class="book_now_btn button_hover" value="Book Now">
            </div>
        </div>
    </div>
</form>