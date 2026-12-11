const { mongoose, connectUserModel } = require('./models/user');

const deleteUser = async () => {
  try {
    const user = await connectUserModel('quandb');
    await user.deleteOne({ name: 'quannew' });
    const userFind = await user.find();
    console.log('Remaining users after delete: ' + userFind);
  } catch (err) {
    console.error(err);
  } finally {
    await mongoose.disconnect();
  }
};

deleteUser();
