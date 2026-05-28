    <div class="position-relative"> 
        <!-- wrapper for popup positioning -->
        <div class="input-group">
            <input 
                type="text" 
                class="form-control" 
                id="dateRange"
                name="dateRange" 
                placeholder="Select date range" 
                readonly 
                aria-describedby="dateRangeIcon"
            />
            <span class="input-group-text" id="dateRangeIcon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                </svg>
            </span>
        </div>

        <!-- Calendar Popup -->
        <div class="calendar-popup shadow position-absolute bg-white rounded" id="calendarPopup">
            <div class="p-3 calendar-content">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Select Date Range</h6>
                </div>

                <div class="d-flex gap-4 calendars-container">
                    <div class="single-calendar flex-fill" id="cal1"></div>
                    <div class="single-calendar flex-fill" id="cal2"></div>
                </div>

                <div class="range-info d-flex justify-content-between p-3 bg-light rounded mt-3">
                    <div>
                        <div class="small text-muted">From</div>
                        <strong id="fromDisplay">-</strong>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">To</div>
                        <strong id="toDisplay">-</strong>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clearBtn">Clear</button>
                    <button type="button" class="btn btn-sm btn-primary" id="applyBtn">Apply</button>
                </div>
            </div>
        </div>
    </div>