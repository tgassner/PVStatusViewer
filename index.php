<!DOCTYPE html>
<html lang="de">
<head>
    <title>PV Status Viewer</title>
    <script src="js/chart.min.js"></script>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            box-sizing: border-box;
        }

        #mainRightPartDiv {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 50%;
            box-sizing: border-box;
            overflow: hidden;
        }

        #mainRightUpperPartDiv,
        #mainRightLowerPartDiv {
            display: flex;
            flex-direction: row;
            height: 50%;
            width: 100%;
            box-sizing: border-box;
            overflow: hidden;
        }

        #WeatherMainDiv {
            flex-direction: column;
            justify-content: space-between;
            padding: 0.6vh 0.8vw;
            width: 25%;
        }

        .mainDivClass {
            display: flex;
            border: 1px solid black;
            border-radius: 8px;
            margin: 2px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .weatherSubClass {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 0.4vh;
            min-height: 0;
        }

        .weatherImageClass {
            max-height: 13vh;
            max-width: 13vh;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .weatherTextClass {
            text-align: center;
            font-family: khand, Helvetica, Arial, sans-serif;
            color: rgb(0, 150, 190);
            font-size: 1.8vmin;
            line-height: 1.1;
        }

        .hide {
            display: none !important;
        }

        #askiDataDiv {
            width: 25%;
            flex-direction: column;
            padding: 0.4vh 0.4vw;
        }

        #askiDataDiv h2 {
            margin: 0.2vh 0 0.3vh 0;
            font-size: 2.1vmin;
            line-height: 1.1;
            text-align: center;
            font-family: khand, Helvetica, Arial, sans-serif;
        }

        #askiValuesTable {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
            font-family: khand, Helvetica, Arial, sans-serif;
            font-size: 1.45vmin;
        }

        #askiValuesTable .aski-row {
            border-bottom: 1px solid rgba(0, 0, 0, 0.15);
        }

        #askiValuesTable .aski-row:last-child {
            border-bottom: none;
        }

        #askiValuesTable .aski-label-td {
            padding: 0.08vh 0.3vw;
            line-height: 1.05;
        }

        #askiValuesTable .aski-value-td {
            padding: 0.08vh 0.3vw;
            line-height: 1.05;
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        #inputOutputTimeMainDiv {
            width: 75%;
            flex-direction: column;
            justify-content: center;
            position: relative;
            padding: 0.5vh 1vw;
        }

        #Uhrzeit {
            text-align: center;
            font-family: khand, Helvetica, Arial, sans-serif;
            font-size: 20vmin;
            font-weight: bolder;
            line-height: 0.92;
        }

        #DatumAll {
            display: flex;
            flex-direction: row;
            margin-top: 0.8vh;
        }

        #DatumLeft,
        #DatumRight {
            display: flex;
            flex-direction: column;
            width: 50%;
        }

        #DatumNumeric,
        #DatumMonth {
            font-family: khand, Helvetica, Arial, sans-serif;
            font-size: 3.8vmin;
            text-align: right;
            font-weight: bolder;
            line-height: 1.1;
            padding-right: 2vw;
        }

        #DatumWeekday,
        #DatumKw {
            font-family: khand, Helvetica, Arial, sans-serif;
            font-size: 3.8vmin;
            text-align: right;
            font-weight: bolder;
            line-height: 1.1;
            padding-right: 2vw;
        }

        .fan-rotor-spin {
            transform-origin: 32px 32px;
            animation: fan-spin 1.2s linear infinite;
        }

        @keyframes fan-spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
    </style>
</head>
<body style="margin: 0.7vmin;">

<div id="mainTableDiv" style="display: flex;  flex-direction: row; height: 98vh; width:98vw">
    <div id="mainleftPartDiv" style="display: flex; flex-direction: row; height: 100%; width:50%">

        <iframe
                id="askiFrame"
                src="http://aski.intern/dashboards/6a44f589?mode=minimal"
                style="width: 100%; height: 100%; border: 0;"
                referrerpolicy="no-referrer-when-downgrade"
        ></iframe>


    </div>
    <div id="mainRightPartDiv">
        <div id="mainRightUpperPartDiv">
            <div id="WeatherMainDiv" class="mainDivClass">
                <div id="weatherHeadline" class="" style="text-align: center; font-family:khand, Helvetica, Arial, sans-serif; color: rgb(0,150,190); font-size: 3vmin; margin-left:8px">Wetter</div>

                <div id="weatherRainIconDiv" class="weatherSubClass hide">
                    <div class="weatherTextClass">Regen</div>
                    <img src="img/rain.png" class="weatherImageClass" alt="Regen">
                </div>

                <div id="weatherDryIconDiv"  class="weatherSubClass hide">
                    <div class="weatherTextClass">Trocken</div>
                    <img src="img/dry.png"  class="weatherImageClass" alt="Trocken - kein Regen">
                </div>

                <div id="weatherWindIconDiv" class="weatherSubClass hide">
                    <div class="weatherTextClass">Sturm</div>
                    <img src="img/wind.png" class="weatherImageClass" alt="Wind">
                </div>

                <div id="weatherLullIconDiv" class="weatherSubClass hide">
                    <div class="weatherTextClass">Flaute</div>
                    <img src="img/loll.png" class="weatherImageClass" alt="Flaute">
                </div>
            </div>
            <div id="SensorMainDiv" class="mainDivClass" style="flex-direction:column;width:75%; position:relative; box-sizing: border-box;">
                <div style="display: flex; flex-direction: row; margin-top: 1vh; margin-bottom: 2vh;">
                    <div style="height:6vmin; display: flex; margin-left:auto; margin-right:auto"><img src="img/td_sz.svg" style="height:100%;width:100%" alt=""></div>
                    <div style="height:6vmin; display: flex; margin-left:auto; margin-right:auto"><img src="img/PLEXIGLAS-in-jeder-Form.svg" style="height:100%;width:100%" alt=""></div>
                    <div style="height:6vmin; display: flex; margin-left:auto; margin-right:auto"><img src="img/token_gelb.svg" style="height:100%;width:100% " alt=""></div>
                </div>

                <div style="display: flex; flex-direction: row; height:38vh">
                    <div style="display: flex; flex-direction: column;">
                        <div id="homeAssistantStatusFenster" style="margin-right:auto; margin-left: auto;padding-top: 0.5vh"> </div>
                    </div>
                    <table style="margin-right:auto; margin-left: auto; border-collapse: collapse; font-family:khand, Helvetica, Arial, sans-serif; font-size: 1.7vmin; font-weight: bold;">
                        <tr style="border-bottom: 2px solid black;">
                            <th style="border-right: 1px solid gray; padding-right: 10px; text-align: left">Sensor</th>
                            <th style="padding-left: 10px;border-right: 1px solid gray; padding-right: 10px">°C</th>
                            <th style="padding-left: 10px;border-right: 1px solid gray; padding-right: 10px">% rF </th>
                            <th style="padding-left: 10px;">𝜏 °C</th>
                        </tr>
                        <!--
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;padding-right: 10px">Verarbeitung</td>
                            <td id="tdVerarbeitungGrad" style="padding-left: 10px; border-right: 1px solid gray; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td id="tdVerarbeitungProzent" style="padding-left: 20px; border-right: 1px solid gray;border-right: 1px solid gray; padding-right: 10px"></td>
                            <td id="tdVerarbeitungTaupunkt" style="padding-left: 20px; "></td>
                        </tr>
                        -->
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Zuschnitt Mitte</td>
                            <td id="tdZuschnittMitteGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Zuschnitt Decke</td>
                            <td id="tdZuschnittDeckeGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"> </td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Kino</td>
                            <td id="tdKinoGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Draußen</td>
                            <td id="tdDrauszenGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Halle Rolltor</td>
                            <td id="tdHalleRolltorGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td id="tdHalleRolltorProzent" style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td id="tdHalleRolltorTaupunkt" style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Halle Laser</td>
                            <td id="tdHalleLaserGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Halle Laser Decke</td>
                            <td id="tdHalleLaserDeckeGrad" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>

                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Sauna Abluft</td>
                            <td id="tdSaunaAbluft" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td rowspan="4" colspan="2" style="padding-left: 20px; border-right: 0 solid gray; padding-right: 10px; border-bottom: 0 solid gray;">
                                <svg id="fan-stopped" style="display:none" width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Lüfter aus">
                                    <!-- Äußerer Ring -->
                                    <circle cx="32" cy="32" r="27" stroke="#94A3B8" stroke-width="3" fill="#F1F5F9" />
                                    <!-- Lüfterblätter (ruhig, leicht versetzt) -->
                                    <path d="M32 27C27 14 16 16 17 26C18 32 25 32 28 31" fill="#64748B" />
                                    <path d="M37 32C50 27 48 16 38 17C32 18 32 25 33 28" fill="#64748B" />
                                    <path d="M32 37C37 50 48 48 47 38C46 32 39 32 36 33" fill="#64748B" />
                                    <path d="M27 32C14 37 16 48 26 47C32 46 32 39 31 36" fill="#64748B" />
                                    <!-- Nabe -->
                                    <circle cx="32" cy="32" r="6" fill="#475569" />
                                    <circle cx="32" cy="32" r="2.5" fill="#E2E8F0" />
                                </svg>

                                <svg id="fan-running" style="display:none" width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Lüfter läuft">
                                    <!-- Äußerer Ring -->
                                    <circle cx="32" cy="32" r="27" stroke="#16A34A" stroke-width="3" fill="#F0FDF4" />
                                    <!-- Drehende Blätter -->
                                    <g class="fan-rotor-spin">
                                        <path d="M32 27C26 12 14 15 16 26C17 32 25 32 28 31" fill="#22C55E" />
                                        <path d="M37 32C52 26 49 14 38 16C32 17 32 25 33 28" fill="#22C55E" />
                                        <path d="M32 37C38 52 50 49 48 38C47 32 39 32 36 33" fill="#22C55E" />
                                        <path d="M27 32C12 38 15 50 26 48C32 47 32 39 31 36" fill="#22C55E" />
                                        <!-- Nabe -->
                                        <circle cx="32" cy="32" r="6" fill="#15803D" />
                                        <circle cx="32" cy="32" r="2.5" fill="#DCFCE7" />
                                    </g>
                                </svg>
                            </td>
                            <!-- <td style="padding-left: 20px; "></td> -->
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Sauna Zuluft</td>
                            <td id="tdSaunaZuluft" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <!-- <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td> -->
                            <!-- <td style="padding-left: 20px; "></td> -->
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Sauna Decke</td>
                            <td id="tdSaunaDecke" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <!-- <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td> -->
                            <!-- <td style="padding-left: 20px; "></td> -->
                        </tr>
                        <tr style="border-bottom: 1px solid gray;">
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Sauna Stromkasten</td>
                            <td id="tdSaunaStromkasten" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <!-- <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td> -->
                            <!-- <td style="padding-left: 20px; "></td> -->
                        </tr>

                        <!--
                        <tr>
                            <td style="border-right: 1px solid gray;; padding-right: 10px">Kleberaum</td>
                            <td id="tdKleberaum" style="padding-left: 10px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; border-right: 1px solid gray; padding-right: 10px"></td>
                            <td style="padding-left: 20px; "></td>
                        </tr>
                        -->
                    </table>
                </div>
                <div style="position: absolute; right:5px; font-size: 1.6vmin; bottom: 5px" id="lastrefresh"></div>
            </div>

        </div>
        <div id="mainRightLowerPartDiv">
            <div id="askiDataDiv" class="mainDivClass">
            </div>
            <div id="inputOutputTimeMainDiv" class="mainDivClass">
                <div id="Uhrzeit"></div>
                <div id="DatumAll">
                    <div id="DatumLeft">
                        <div id="DatumNumeric"></div>
                        <div id="DatumMonth"></div>
                    </div>
                    <div id="DatumRight">
                        <div id="DatumWeekday"></div>
                        <div id="DatumKw"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
	const timeDownloaderUrl = "timeDownloader.php";
    const verarbeitungTempFeuchtDownloaderUrl = "tempFeuchtDownloaderVerarbeitung.php"
    const zuschnittTempDownloaderUrl = "tempDownloaderZuschnitt.php"
    const saunaUrl = "tempDownloaderSauna.php"
    const halleDurchgangTempFeuchtDownloaderUrl = "tempFeuchtDownloaderHalleDurchgang.php"
    const halleLaserTempDownloaderUrl = "tempDownloaderHalleLaserKleberaum.php"
    const homeAssistantStatusFensterDownloaderUrl = "homeAssistantStates.php";
    const statusWetterDownloaderUrl = "statusDownloaderWetter.php";
    const askiDownloaderUrl = "askiCaller.php";

	var currentPowerUnit;
	var gridStatus;
	var gridPowerGlobal;
	var loadStatus;
	var loadPower;
	var pvStatus;
	var pvPower;
	var overageVar;
	var countCurrentPowerFlow = 0;
	var countPowerDetails = 0;
	var countTime = 0;
	var timeStampCurrentPowerFlow = "";
	
	var timeUnitPowerDetails;
	var powerUnitPowerDetails;
	var historyLastTimeUpdateView;

    homeAssistantInfoDownloader();
    setInterval(homeAssistantInfoDownloader, 3000); // 3 Sekunden

    loadShellyData();
    setInterval(loadShellyData, 8000); // 8 Sekunden

    dateTimeView();
    setInterval(dateTimeView, 2000); // 2 Sekunden

    statusWetterDownloader();
    setInterval(statusWetterDownloader, 5000); // 5 Sekunden

    loadAskiData();
    setInterval(loadAskiData, 5000); // 5 Sekunden

    setTimeout(reloadPage, 3720000); // reload complete page every 62 minutes...

    let currentdate = new Date();
    let timeStampLastReload = getHours(currentdate) + ":" + getMinutes(currentdate) + ":" + getSeconds(currentdate);

    document.getElementById("lastrefresh").innerHTML = "Last Reload:" + timeStampLastReload;

    function reloadPage() {
        let nowMillis = new Date().getTime();

        if (((lastSuccessfullPowerDetailsDownload - nowMillis) > (1000 * 60 * 32)) // falls der letzte erfolgreiche long History call länger als 32 min her ist
           || (((lastSuccessfulCurrentPowerFlowDownload - nowMillis) > (1000 * 60 * 10)))) // ODER falls der letzte erfolgreiche current value call länger als 10 min her ist
        {
            window.location.reload();
        }
    }

    async function statusWetterDownloader() {
        try {
            const data = await fetchJsonSafe(statusWetterDownloaderUrl);
            if (data) {
                let regen = data.regen;
                let wind = data.wind;

                if (regen) {
                    document.getElementById("weatherRainIconDiv").classList.remove("hide");
                    document.getElementById("weatherDryIconDiv").classList.add("hide");
                } else {
                    document.getElementById("weatherRainIconDiv").classList.add("hide");
                    document.getElementById("weatherDryIconDiv").classList.remove("hide");
                }

                if (wind) {
                    document.getElementById("weatherWindIconDiv").classList.remove("hide");
                    document.getElementById("weatherLullIconDiv").classList.add("hide");
                } else {
                    document.getElementById("weatherWindIconDiv").classList.add("hide");
                    document.getElementById("weatherLullIconDiv").classList.remove("hide");
                }
            } else {
                resetWetterData();
            }
        } catch (err) {
            resetWetterData();
            console.error('Fehler beim Laden von ' + statusWetterDownloaderUrl + ':', err.message);
        }
    }

    function resetWetterData() {
        document.getElementById("weatherRainIconDiv").classList.add("hide");
        document.getElementById("weatherDryIconDiv").classList.add("hide");
        document.getElementById("weatherWindIconDiv").classList.add("hide");
        document.getElementById("weatherLullIconDiv").classList.add("hide");
    }

    function dateTimeView() {
        let currentDate = new Date();
        document.getElementById("Uhrzeit").innerHTML = `${getHours(currentDate)}:${getMinutes(currentDate)}`;
        document.getElementById("DatumNumeric").innerHTML = getDays(currentDate) + "." + getMonths(currentDate) + "." +getYears(currentDate);
        document.getElementById("DatumMonth").innerHTML = getDays(currentDate) + ". " + getMonthName(currentDate).substring(0, 3) + "  " +getYears(currentDate);
        document.getElementById("DatumWeekday").innerHTML = getDayOfWeek(currentDate);
        document.getElementById("DatumKw").innerHTML = "KW-" + getWeek(currentDate);
    }

    async function homeAssistantInfoDownloader() {
        try {
            const data = await fetchJsonSafe(homeAssistantStatusFensterDownloaderUrl);
            if (data) {
                let html = "<table style='margin-right:auto; margin-left: auto; font-family:khand, Helvetica, Arial, sans-serif; font-size: 1.6vmin; font-weight: bold;border-collapse: collapse;'>";
                html += "<tr style='margin-right=1vh;border-bottom: 2px solid black'>";
                html += "<td style='border-right: 1px solid gray;padding-right: 10px;vertical-align: bottom'>Fenster</td>";
                html += "<td style='border-right: 1px solid gray;padding-left: 10px;padding-right: 10px;;vertical-align: bottom'>Status</td>";
                html += "<td style='padding-left: 1vh;vertical-align: bottom'>schließt auto-<br>matisch in</td>";
                html += "</tr>";
                for (const shutterId in data) {
                    let shutter = data[shutterId];
                    let name = shutter["name"];
                    nameParts = name.split(" ");
                    if (nameParts.length === 2) {
                        name = "<span style='font-weight: normal'>" + nameParts[0] + "</span><br>" + nameParts[1];
                    } else if (nameParts.length === 3) {
                        name = "<span style='font-weight: normal'>" + nameParts[0] + "</span><br>" + nameParts[1] + " " + nameParts[2];
                    }

                    let state = shutter["state"];
                    let timerActive = shutter["timerActive"];
                    let timeToClose = shutter["timeToClose"];

                    let stateAdditionalStyle = "";
                    if (state.toUpperCase() === "OFFEN" || state.toUpperCase() === "OPEN") {
                        stateAdditionalStyle = "background: aquamarine;";
                    } else if (state.toUpperCase() === "ÖFFNEND" || state.toUpperCase() === "OPENING") {
                        stateAdditionalStyle = "background: cadetblue;";
                    } else if (state.toUpperCase() === "SCHLIESSEND" || state.toUpperCase() === "CLOSING") {
                        stateAdditionalStyle = "background: cadetblue;";
                    }

                    html += "<tr style='border-top: 1px solid gray'>";
                    html += "<td style='border-right: 1px solid gray;padding-right: 1vh;'>" + name + "</td>";
                    html += "<td style='border-right: 1px solid gray;padding-left: 1vh;padding-right: 1vh;" + stateAdditionalStyle + "'>" + state + "</td>";
                    if (timerActive) {
                        html += "<td style='padding-left: 1vh;'>" + timeToClose + "</td>";
                    } else {
                        html += "<td style='padding-left: 1vh;'></td>";
                    }
                    html += "</tr>";
                }
                html += "</table>";

                document.getElementById("homeAssistantStatusFenster").innerHTML = html;

            } else {
                document.getElementById("homeAssistantStatusFenster").innerHTML = "";
            }
        } catch (err) {
            document.getElementById("homeAssistantStatusFenster").innerHTML = "";
            console.error('Fehler beim Laden von ' + homeAssistantStatusFensterDownloaderUrl + ':', err.message);
        }
    }

    async function loadAskiData() {
        try {
            const data = await fetchJsonSafe(askiDownloaderUrl);
            let ok = data.ok;
            if (!ok) {
                document.getElementById("askiDataDiv").innerHTML = "Daten vom Aski nicht OK<br>🤷🤦‍♀️🤦‍♂️🙈";
            }

            const askiServerTime = getTimeFromUtcTimestamp(data.timestamp);
            let gridPower = data?.grid?.power_kw ?? "not available";
            let pvPowerTotal = data?.pv?.power_kw ?? "not available";
            let batteryStateOfCharge = data?.battery?.soc_percent ?? "not available";
            let batteryCurrentPower = data?.battery?.power_kw ?? "not available";
            const consumptionWithoutWallboxes = data?.consumption?.without_wallboxes_kw ?? "not available";
            const totalConsumptionWithWallboxes = data?.consumption?.total_kw ?? "not available";

            const inverters = data?.pv?.sources_kw ?? {};
            let inverterOutputs = [];
            if (inverters && typeof inverters === "object") {
                for (const [inverterKey, rawPowerKw] of Object.entries(inverters)) {
                    const powerKw = typeof rawPowerKw === "number" && Number.isFinite(rawPowerKw) ? rawPowerKw : 0;
                    inverterOutputs.push([inverterKey, powerKw + " kw"]);
                }
            }

            let wallboxenOutputs = [];
            const wallboxen = data?.wallboxes?.items ?? [];
            for (const wallBox of wallboxen) {
                if (!wallBox || typeof wallBox !== "object") continue;

                //const id = wallBox.id ?? null;
                const name = wallBox.name ?? "Unbekannte Wallbox";
                //const status = wallBox.status ?? "Unbekannt";
                const powerKw = typeof wallBox.power_kw === "number" ? wallBox.power_kw : 0;
                //const sessionKwh = typeof wallBox.session_kwh === "number" ? wallBox.session_kwh : 0;
                //const totalKwh = typeof wallBox.total_kwh === "number" ? wallBox.total_kwh : 0;
                //const maxCurrentA = typeof wallBox.max_current_a === "number" ? wallBox.max_current_a : 0;
                wallboxenOutputs.push([name, powerKw + " kw"]);
            }

            let html = "<h2 style='text-align: center; font-family:khand, Helvetica, Arial, sans-serif;'> Aktuelle Stromdaten </h2>";

            html += "<table id='askiValuesTable'><tbody>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Verbrauch excl. Wallboxen" + "</td>" + "<td class='aski-value-td'>" + consumptionWithoutWallboxes + " kw" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Verbrauch incl. Wallboxen" + "</td>" + "<td class='aski-value-td'>" + totalConsumptionWithWallboxes + " kw" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Netzbezug" + "</td>" + "<td class='aski-value-td'>" + gridPower + " kw" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "PV-Leistung" + "</td>" + "<td class='aski-value-td'>" + pvPowerTotal + " kw" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Wechselrichter"  + "</td>" + "<td class='aski-value-td'></td>";
            html += "</tr>";
            for (const inverterOutput of inverterOutputs) {
                html += "<tr class='aski-row'>";
                html += "<td class='aski-label-td' style='padding-left: 2vw'>" + inverterOutput[0] + "</td>" + "<td class='aski-value-td'>" + inverterOutput[1] + "</td>";
                html += "</tr>";
            }

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Batterie Ladestand" + "</td>" + "<td class='aski-value-td'>" + batteryStateOfCharge + " %" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Batterie " + (batteryCurrentPower > 0 ? "<span style='color: darkred'>Entl</span>" : "L") + "adeleistung" + "</td>" + "<td class='aski-value-td'>" + Math.abs(batteryCurrentPower) + " kw" + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Wallboxen"  + "</td>" + "<td class='aski-value-td'></td>";
            html += "</tr>";

            for (const wallboxenOutput of wallboxenOutputs) {
                html += "<tr class='aski-row'>";
                html += "<td class='aski-label-td' style='padding-left: 2vw'>" + wallboxenOutput[0] + "</td>" + "<td class='aski-value-td'>" + wallboxenOutput[1] + "</td>";
                html += "</tr>";
            }

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Aski Serverzeit" + "</td>" + "<td class='aski-value-td'>" + askiServerTime + "</td>";
            html += "</tr>";

            html += "<tr class='aski-row'>";
            html += "<td class='aski-label-td'>" + "Last Reload" + "</td>" + "<td class='aski-value-td'>" + getCurrentClientTime() + "</td>";
            html += "</tr>";

            html += "</tbody></table>";
            document.getElementById("askiDataDiv").innerHTML = html;
        } catch (err) {
            console.error('Fehler beim Laden:', err.message);
            document.getElementById("askiDataDiv").innerHTML = "Fehler beim Laden der Daten vom Aski: " + err.message;
        }
    }

    function getTimeFromUtcTimestamp(timestamp, fallback = "") {
        if (typeof timestamp !== "string" || timestamp.trim() === "") {
            return fallback;
        }

        const date = new Date(timestamp);

        // Prüft, ob ein gültiges Datum geparst wurde (ungültig -> getTime() ist NaN)
        if (Number.isNaN(date.getTime())) {
            return fallback;
        }

        const hh = String(date.getHours()).padStart(2, "0");
        const mm = String(date.getMinutes()).padStart(2, "0");
        const ss = String(date.getSeconds()).padStart(2, "0");

        return `${hh}:${mm}:${ss}`;
    }

    function getCurrentClientTime() {
        const date = new Date();

        const hh = String(date.getHours()).padStart(2, "0");
        const mm = String(date.getMinutes()).padStart(2, "0");
        const ss = String(date.getSeconds()).padStart(2, "0");

        return `${hh}:${mm}:${ss}`;
    }

    /**
     * Ruft JSON-Daten fehlertolerant von einer URL ab (inkl. Timeout & HTTP-Check).
     *
     * @param {string} url - Die Ziel-URL
     * @param {object} options - Optionale fetch-Optionen (z.B. method, headers, body)
     * @param {number} timeoutMs - Timeout in Millisekunden (Standard: 8000ms)
     * @returns {Promise<any>} Das geparste JSON-Objekt
     */
    async function fetchJsonSafe(url, options = {}, timeoutMs = 8000) {
        // 1. Timeout-Steuerung aufsetzen (bricht den Request ab, wenn der Server hängt)
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), timeoutMs);

        try {
            const response = await fetch(url, {
                ...options,
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json',
                    ...options.headers
                }
            });

            // 2. Prüfen, ob der HTTP-Status im Erfolgsbereich (200-299) liegt
            // (fetch wirft bei 404 oder 500 standardmäßig KEINEN Fehler!)
            if (!response.ok) {
                throw new Error(`HTTP-Fehler! Status: ${response.status} (${response.statusText})`);
            }

            // 3. Sicherstellen, dass auch wirklich JSON zurückkommt (verhindert SyntaxError bei HTML-Fehlerseiten)
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new TypeError(`Ungültiges Format: Erwartet wurde JSON, erhalten wurde "${contentType}"`);
            }

            // 4. JSON parsen und zurückgeben
            return await response.json();

        } catch (error) {
            // Unterscheiden, ob es ein Timeout oder ein echter Netzwerk-/Parse-Fehler war
            if (error.name === 'AbortError') {
                throw new Error(`Zeitüberschreitung: Der Server hat nicht innerhalb von ${timeoutMs}ms geantwortet.`);
            }
            throw error; // Fehler an den Aufrufer weiterreichen
        } finally {
            // Timer immer sauber aufräumen
            clearTimeout(timeoutId);
        }
    }

    function calcTaupunkt(tempCelsius, relFeuchte) {

        let a;
        let b;

        if (tempCelsius >= 0) {
            a = 7.5;
            b = 237.3;
        } else if (tempCelsius < 0) {
            a = 7.6;
            b = 240.7;
        }

        // Sättigungsdampfdruck in hPa
        let sdd = 6.1078 * Math.pow(10, (a * tempCelsius) / (b + tempCelsius));

        // Dampfdruck in hPa
        let dd = sdd * (relFeuchte / 100);

        // v-Parameter
        let v = Math.log10(dd / 6.1078);

        // Taupunkttemperatur (°C)
        let tt = (b * v) / (a - v);
        return Math.round((tt + Number.EPSILON) * 100) / 100;
    }

    function loadShellyData() {
        loadSaunaData();
        loadZuschnittData();
        loadHalleRolltorData();
        loadHalleLaserData();
        //loadVerarbeitungData();
	}

    async function loadSaunaData() {
        try {
            const data = await fetchJsonSafe(saunaUrl);
            if (data) {
                document.getElementById("tdSaunaAbluft").innerHTML = data?.tmpAbluft ?? "";
                document.getElementById("tdSaunaZuluft").innerHTML = data?.tmpZuluft ?? "";
                document.getElementById("tdSaunaDecke").innerHTML = data?.tmpDecke ?? "";
                document.getElementById("tdSaunaStromkasten").innerHTML = data?.tmpStromkasten ?? "";

                if (data?.lueftungAn !== undefined && data?.lueftungAn !== null) {
                    const lueftungAn = data?.lueftungAn;
                    document.getElementById("fan-running").style.display = lueftungAn ? "inline-block" : "none";
                    document.getElementById("fan-stopped").style.display = lueftungAn ? "none" : "inline-block";
                } else {
                    document.getElementById("fan-running").style.display = "none";
                    document.getElementById("fan-stopped").style.display = "none";
                }

                setTemperatureConditionedCssColor(data?.tmpAbluft, "tdSaunaAbluft");
                setTemperatureConditionedCssColor(data?.tmpZuluft, "tdSaunaZuluft");
                setTemperatureConditionedCssColor(data?.tmpDecke, "tdSaunaDecke");
                setTemperatureConditionedCssColor(data?.tmpStromkasten, "tdSaunaStromkasten");
            } else {
                resetSaunaData();
            }
        } catch (err) {
            resetSaunaData();
            console.error('Fehler beim Laden von ' + saunaUrl + ':', err.message);
        }
    }

    function resetSaunaData() {
        document.getElementById("tdSaunaAbluft").innerHTML = "";
        document.getElementById("tdSaunaZuluft").innerHTML = "";
        document.getElementById("tdSaunaDecke").innerHTML = "";
        document.getElementById("tdSaunaStromkasten").innerHTML = "";
        document.getElementById("fan-running").style.display = "none";
        document.getElementById("fan-stopped").style.display = "none";
        setNeutralCss("tdSaunaAbluft");
        setNeutralCss("tdSaunaZuluft");
        setNeutralCss("tdSaunaDecke");
        setNeutralCss("tdSaunaStromkasten");
    }

    function setTemperatureConditionedCssColor(abluftTemperaturValue, htmlId) {
        if (Number.isFinite(abluftTemperaturValue)) {
            if (abluftTemperaturValue > 48) {
                setErrorCss(htmlId);
            } else if (abluftTemperaturValue > 40) {
                setWarnCss(htmlId);
            } else {
                setNeutralCss(htmlId);
            }
        }
    }

    function setNeutralCss(htmlId) {
        document.getElementById(htmlId).style.backgroundColor = "#FFFFFF";
        document.getElementById(htmlId).style.color = "#000000";
    }

    function setWarnCss(htmlId) {
        document.getElementById(htmlId).style.backgroundColor = "#FFF3CD";
        document.getElementById(htmlId).style.color = "#663C00";
    }

    function setErrorCss(htmlId) {
        document.getElementById(htmlId).style.backgroundColor = "#D32F2F";
        document.getElementById(htmlId).style.color = "#FFFFFF";
    }

    async function loadZuschnittData() {
        try {
            document.getElementById("tdDrauszenGrad").style.backgroundColor = "#ffffff";
            document.getElementById("tdZuschnittMitteGrad").innerHTML = "";
            document.getElementById("tdZuschnittDeckeGrad").innerHTML = "";
            document.getElementById("tdKinoGrad").innerHTML = "";
            document.getElementById("tdDrauszenGrad").innerHTML = "";
            const data = await fetchJsonSafe(zuschnittTempDownloaderUrl);
            if (data) {
                document.getElementById("tdZuschnittMitteGrad").innerHTML = data?.tmpMitte ?? "";
                document.getElementById("tdZuschnittDeckeGrad").innerHTML = data?.tmpDecke ?? "";
                document.getElementById("tdKinoGrad").innerHTML = data?.tmpKino ?? "";
                document.getElementById("tdDrauszenGrad").innerHTML = data?.tmpAussen ?? "";

                if (data?.tempAussen) {
                    if (data?.tempAussen >= 30.0) {
                        document.getElementById("tdDrauszenGrad").style.backgroundColor = "#ff474c";
                    } else if (data?.tempAussen <= 15) {
                        document.getElementById("tdDrauszenGrad").style.backgroundColor = "#eaf6f9";
                    } else {
                        document.getElementById("tdDrauszenGrad").style.backgroundColor = "#ffffff";
                    }
                }

            }
        } catch (err) {
            console.error('Fehler beim Laden von ' + zuschnittTempDownloaderUrl + ':', err.message);
        }
    }

    async function loadHalleRolltorData() {
        try {
            document.getElementById("tdHalleRolltorGrad").innerHTML = "";
            document.getElementById("tdHalleRolltorProzent").innerHTML = "";
            document.getElementById("tdHalleRolltorTaupunkt").innerHTML = "";
            const data = await fetchJsonSafe(halleDurchgangTempFeuchtDownloaderUrl);
            if (data) {
                console.log(data);
                document.getElementById("tdHalleRolltorGrad").innerHTML = data?.tmp ?? "";
                document.getElementById("tdHalleRolltorProzent").innerHTML = data?.feucht ?? "";

                if (Number.isFinite(data?.tmp) && Number.isFinite(data?.feucht)) {
                    document.getElementById("tdHalleRolltorTaupunkt").innerHTML = calcTaupunkt(data.tmp, data.feucht);
                }
            }
        } catch (err) {
            console.error('Fehler beim Laden von ' + halleDurchgangTempFeuchtDownloaderUrl + ':', err.message);
        }
    }

    async function loadVerarbeitungData() {
        try {
            document.getElementById("tdVerarbeitungGrad").innerHTML = "";
            document.getElementById("tdVerarbeitungProzent").innerHTML = "";
            document.getElementById("tdVerarbeitungTaupunkt").innerHTML = "";
            const data = await fetchJsonSafe(verarbeitungTempFeuchtDownloaderUrl);
            if (data) {
                console.log(data);
                document.getElementById("tdVerarbeitungGrad").innerHTML = data?.tmp ?? "";
                document.getElementById("tdVerarbeitungProzent").innerHTML = data?.feucht ?? "";

                if (Number.isFinite(data?.tmp) && Number.isFinite(data?.feucht)) {
                    document.getElementById("tdVerarbeitungTaupunkt").innerHTML(calcTaupunkt(data.tmp, data.feucht));
                }
            }
        } catch (err) {
            console.error('Fehler beim Laden von ' + verarbeitungTempFeuchtDownloaderUrl + ':', err.message);
        }
    }

    async function loadHalleLaserData() {
        try {
            document.getElementById("tdHalleLaserGrad").innerHTML = "";
            document.getElementById("tdHalleLaserDeckeGrad").innerHTML = "";
            //document.getElementById("tdKleberaum").innerHTML = "";
            const data = await fetchJsonSafe(halleLaserTempDownloaderUrl);
            if (data) {
                document.getElementById("tdHalleLaserGrad").innerHTML = data?.tmpHalleLaser ?? "";
                document.getElementById("tdHalleLaserDeckeGrad").innerHTML = data?.tmpKleberaum ?? "";
                //document.getElementById("tdKleberaum").innerHTML = data?.tmpHalleDecke ?? "";
            }
        } catch (err) {
            console.error('Fehler beim Laden von ' + halleLaserTempDownloaderUrl + ':', err.message);
        }
    }

    function isValidNumber(value) {
        if (typeof value === "number") {
            return Number.isFinite(value);
        }
        if (typeof value === "string" && value.trim() !== "") {
            return Number.isFinite(Number(value));
        }
        return false;
    }

    /**
     * thx to https://itbalance.de/javascript-und-die-kalenderwoche/
     * @param d
     * @returns {number|number|*}
     */
    function getWeek(d){

        if (!d) {
            return 0;
        }

        let date;
        if (d instanceof Date) {
            date = new Date(d.getTime());
        } else {
            // deliver JSON Date
            if (d.includes(" ")) {
                d = d.substring(0, d.indexOf(' '));
            }
            const x = d.split('-');
            date = new Date(x[0], x[1] - 1, x[2], 11); // 11 = independent of time zone date switch
        }
        // january, 4th is always in week 1.
        const week1 = new Date(date.getFullYear(), 0, 4, 11, 0, 0, 0);
        const week1Monday = new Date(week1.getTime());
        // get the monday of the first week
        week1Monday.setDate(week1Monday.getDate() - (week1Monday.getDay() || 7) + 1);

        // check, if cal week is equal to last week of past year
        if (week1Monday.getTime() > date.getTime()) {
            if (week1Monday.getFullYear() === week1.getFullYear()) {
                return getWeek(new Date(week1Monday.getFullYear() - 1, 11, 31, 11));
            }
            return getWeek(new Date(week1Monday.getFullYear(), 11, 31, 11));
        }

        const firstOfYear  = new Date(date.getFullYear(), 0, 1, 11, 0, 0, 0);
        const lastOfYear  = new Date(date.getFullYear(), 11, 31, 11, 0, 0, 0);

        // check if current year is a leap year
        const isLeap = date.getFullYear() % 4 === 0 && date.getFullYear() % 100 > 0;
        // check if current year has 53 weeks
        const has53 = !isLeap && (firstOfYear.getDay() === 4 && lastOfYear.getDay() === 4)  ||
            (isLeap && (firstOfYear.getDay() === 3 && lastOfYear.getDay() === 4 || firstOfYear.getDay() === 4 && lastOfYear.getDay() === 5));

        const dateMonday = new Date(date.getTime());
        dateMonday.setDate(dateMonday.getDate() - (dateMonday.getDay() || 7) + 1);

        // round is needed due to summer time / winter time difference ends up in non integer calculation
        const weekOffset= (dateMonday.getTime() - week1Monday.getTime()) / 1000 / 60 / 60 / 24;

        const result =  1 + Math.round(weekOffset / 7);
        if(result === 53 && !has53) {
            return 1;
        } else {
            return result;
        }
    }

    function getYears(date) {
        return date.getFullYear();
    }

    function getMonths(date) {
        return (((date.getMonth()+1) < 10) ? "0" : "") + (date.getMonth()+1);
    }

    function getMonthName(date) {
        return date.toLocaleString('default', { month: 'long' });
    }

    function getDays(date) {
        return ((date.getDate() < 10) ? "0" : "") + date.getDate();
    }

    function getHours(date) {
        return ((date.getHours() < 10) ? "0" : "") + date.getHours();
    }

    function getMinutes(date) {
        return ((date.getMinutes() < 10) ? "0" : "") + date.getMinutes();
    }

    function getSeconds(date) {
        return ((date.getSeconds() < 10) ? "0" : "") + date.getSeconds();
    }

    function getDayOfWeek(date) {
        return date.toLocaleString(window.navigator.language, {
            weekday: 'long'
        });
    }
	
</script>

</body>
</html>
