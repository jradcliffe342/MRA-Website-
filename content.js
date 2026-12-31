// Everything an editor would change lives here. In the finished site these become admin screens.
{
const up = 'https://www.mra-racing.org/wp-content/uploads/';
const site = 'https://www.mra-racing.org';
const drive = id => `https://drive.google.com/drive/folders/${id}`;

window.MRA = {
  site,
  // One entry per picture position. Change it once and every page using it changes.
  images: {
    home:      { label: 'Home page lead photo', used: ['Home'], src: up + '4Y8A2670.jpg', alt: 'Two racers leaned into a turn with golden prairie behind them' },
    raceday:   { label: 'Race day', used: ['Race day'], src: up + 'Ray-Thornton-1200x803.jpg', alt: 'Racer number 717 at full lean, knee on the ground' },
    school:    { label: 'New Racers’ School', used: ['Home', 'Schedule'], src: up + '2025-Race-School-1200x813.jpg', alt: 'Race school students lined up on the grid behind a red flag' },
    volunteer: { label: 'Safety crew and volunteers', used: ['Home'], src: up + 'Moham_Mattesen-800x530.jpg', alt: 'A corner marshal hugging a racer beside the track' },
    spectate:  { label: 'Spectators', used: ['Home'], src: up + '2025-Round-1-Wilkerson-Pressuring-Hendry-800x531.jpg', alt: 'Two racers nose to tail seen from the grass at trackside' },
    history:   { label: 'History', used: ['History'], src: up + 'Woody-for-Press-Release-1200x801.jpg', alt: 'MRA founder Woody Witte in his workshop' }
  },
  library: ['4Y8A2670.jpg', 'Ray-Thornton.jpg', '2025-Round-1-AmO-John-Evans.jpg', '2025-Round-1-Sal-Rizzo.jpg', '2025-Round-1-Brad-Hendry.jpg', '2025-Round-1-Wilkerson-Pressuring-Hendry.jpg', '2025-Race-School.jpg', 'Round-1-SuperStreet-Mock-Race-Winner-Ryan-Reasoner.jpg', 'Student-at-PMP-scaled.jpg', 'Moham_Mattesen.jpg', 'DSC_0719.jpg', 'DSC_3700.jpg', 'DSC_4239.jpg', 'HPR_Burke.jpg', 'Woody-for-Press-Release.jpg'].map(f => up + f),

  // stage: before | during | after.  show: embed (opens on our page) | link (opens the other site)
  forms: [
    { id: 'drop', title: 'Drop a class', note: 'Tell us which races you are dropping and why.', url: 'https://docs.google.com/forms/d/e/1FAIpQLSdQWaF0svYLO_rGEd30r3pSL1Wd5bO8I9JUo9wLAvgA_JtAeQ/viewform', stage: 'during', show: 'embed', on: true },
    { id: 'protest', title: 'File a protest', note: 'Have your rulebook section ready. If the rulebook sets a fee for your protest, it must be paid.', url: 'https://docs.google.com/forms/d/e/1FAIpQLSd3cV8ecrKQymbv5Hof2mT0YAtwhLowhOiOUqgWp9VwEvDJ7A/viewform', stage: 'during', show: 'embed', on: true },
    { id: 'register', title: 'Register to race', note: 'Pre-registration ends 11:59 pm the Monday before. A $40 late fee applies after that.', url: 'https://mra.motorsportreg.com/', stage: 'before', show: 'link', on: true },
    { id: 'license', title: 'Buy a license or membership', note: 'Competition and associate memberships, with the checklist.', url: site + '/membership/license-membership-info/#membershipchecklist', stage: 'before', show: 'link', on: true },
    { id: 'ama', title: 'Join or renew AMA', note: 'Every MRA racer needs a valid AMA membership.', url: 'https://fs4.formsite.com/AMARacing/4jkjxulc77/fill?id84=MOROAS', stage: 'before', show: 'link', on: true },
    { id: 'bison', title: 'Bison contingency', note: '2026 program form.', url: 'https://forms.monday.com/forms/2ab08a21e3b8e6277b6c90b88855dd05?r=use1', stage: 'after', show: 'link', on: true },
    { id: 'contingency', title: 'All contingency programs', note: 'Honda, Kawasaki, Yamaha and more.', url: site + '/racers/contingency/', stage: 'after', show: 'link', on: true }
  ],

  raceday: [
    { title: 'Grids', note: 'For the current race day', url: drive('1ycxzT9657Hps14HoQmXh5pSakFRm4CJm') },
    { title: 'Results', note: 'From the current race day', url: drive('1yqIWJykMJOQ4J-sooV-4lRuGDUtgWvOK') },
    { title: 'Schedule and pre‑tech', note: 'Today’s order and checklist', url: site + '/racers/schedule-grids-results/#checklist-and-schedule' },
    { title: 'MRA Live', note: 'Listen to the announcer', url: site + '/mra-live/' },
    { title: 'Current call', note: 'What is on track now', url: site + '/current-call/' },
    { title: 'Rulebook', note: 'Rules and classes', url: site + '/racers/classes-rules/' }
  ],

  events: [
    { date: '2027-04-11', plate: 'NRS', title: 'New Racers’ School', track: 'Pueblo Motorsports Park', extra: ['Online classroom Friday, April 2 at 7:00 pm'] },
    { date: '2027-05-09', plate: '1', title: 'Round 1', track: 'High Plains Raceway', extra: ['Saturday open lapping', 'Saturday 2-hour Ultra LW endurance'], rv: 'https://www.motorsportreg.com/events/rv-carports-for-legion-mra-may-7-8-9-high-plains-raceway-carport-reservations-119161' },
    { date: '2027-06-06', plate: '2', title: 'Round 2', track: 'Pueblo Motorsports Park', extra: ['Saturday open lapping'] },
    { date: '2027-07-11', plate: '3', title: 'Round 3', track: 'Pueblo Motorsports Park', extra: ['Saturday open lapping', 'Saturday 2-hour Ultra LW endurance'] },
    { date: '2027-08-08', plate: '4', title: 'Round 4', track: 'High Plains Raceway', extra: ['Saturday open lapping'], rv: 'https://www.motorsportreg.com/events/rv-carports-for-legion-mra-aug-7-8-high-plains-raceway-carport-reservations-851549' },
    { date: '2027-09-05', plate: '5', title: 'Round 5', track: 'High Plains Raceway', extra: ['Saturday open lapping', 'Saturday 2-hour Ultra LW endurance'], rv: 'https://www.motorsportreg.com/events/rv-carports-for-legion-mra-sep-3-4-5-high-plains-raceway-carport-reservations-006683' }
  ],

  archive: [
    { title: 'Race results', note: '2014 to now, on SpeedHive', url: 'https://speedhive.mylaps.com/Organizations/209571' },
    { title: 'Championship standings', note: '2021 to now, on SpeedHive', url: 'https://speedhive.mylaps.com/Organizations/209571/Championships' },
    { title: 'Lap time archive', note: '2012 to 2019', url: 'https://iestechnologies.com/mra/laptimes.php' }
  ],
  documents: [
    { kind: 'Season programs', items: [['2020', 'https://drive.google.com/file/d/1B2j74LllCvO1t-NS_Q_woPWfFKQ_H978/view'], ['2019', up + '2109-MRA-Program-Web.pdf'], ['2018', up + '2018-MRA-Program-Web-Lnk.pdf'], ['2017', up + '2017-MRA-Program-Web.pdf'], ['2016', up + '2016-MRA-Program-Web.pdf'], ['2015', up + '15MRAProgram_OL.pdf']] },
    { kind: 'Past rulebooks', items: [['2021', up + '2021-MRA-Rulebook-noTOCpublish3.31.pdf'], ['2020', up + '2020-MRA-Rulebook.pdf'], ['2019', up + '2019-MRA-Rulebook-Final.pdf'], ['2018', up + '2018-MRA-Rulebook-Web.pdf'], ['2017', up + '2017-MRA-Rulebook-Web.pdf']] }
  ]
};
}
