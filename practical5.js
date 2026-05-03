// Step 1: Create arrays of objects

// Events list
const events = [
  { id: 1, name: "Tech Fest", date: "2025-09-15", location: "Auditorium" },
  { id: 2, name: "Sports Day", date: "2025-10-05", location: "Sports Ground" },
  { id: 3, name: "Cultural Night", date: "2025-12-20", location: "Main Hall" }
];

// Student profiles
const students = [
  { id: 101, name: "Amit Sharma", branch: "CSE", year: 3 },
  { id: 102, name: "Priya Singh", branch: "IT", year: 2 },
  { id: 103, name: "Ravi Patel", branch: "ECE", year: 4 }
];

// Step 2: Convert to JSON strings
const eventsJSON = JSON.stringify(events);
const studentsJSON = JSON.stringify(students);

// Step 3: Parse JSON strings back to objects
const parsedEvents = JSON.parse(eventsJSON);
const parsedStudents = JSON.parse(studentsJSON);

// Step 4: Display
console.log("📅 Events List:");
parsedEvents.forEach(event => {
  console.log(`${event.id}. ${event.name} - ${event.date} @ ${event.location}`);
});

console.log("\n🎓 Student Profiles:");
parsedStudents.forEach(student => {
  console.log(`${student.id} - ${student.name}, ${student.branch}, Year ${student.year}`);
});
