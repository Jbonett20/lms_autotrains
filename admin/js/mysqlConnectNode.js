const mysql = require('mysql');

class MySQL {
  constructor(config) {
    this.connection = mysql.createConnection(config);
  }

  connect() {
    return new Promise((resolve, reject) => {
      this.connection.connect((error) => {
        if (error) {
          console.error('Error connecting to MySQL:', error);
          reject(error);
        } else {
          console.log('Connected to MySQL!');
          resolve();
        }
      });
    });
  }

  query(sql, args) {
    return new Promise((resolve, reject) => {
      this.connection.query(sql, args, (error, rows) => {
        if (error) {
          console.error('Error executing query:', error);
          reject(error);
        } else {
          resolve(rows);
        }
      });
    });
  }

  end() {
    return new Promise((resolve, reject) => {
      this.connection.end((error) => {
        if (error) {
          console.error('Error disconnecting from MySQL:', error);
          reject(error);
        } else {
          console.log('Disconnected from MySQL!');
          resolve();
        }
      });
    });
  }
}

module.exports = MySQL;