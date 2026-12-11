const { mongoose, connectUserModel } = require('./models/user');

const createUsers = async () => {
  try {
    const user = await connectUserModel('quandb');
    await user.deleteMany({});
    const created = await user.create([
      { name: 'le', age: 41 },
      { name: 'the', age: 22 },
    ]);
    console.log('Created users:', created);
  } catch (err) {
    console.error(err);
  } finally {
    await mongoose.disconnect();
  }
};

createUsers();
