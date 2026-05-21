import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-googlemap', IndexField)
  app.component('detail-googlemap', DetailField)
  app.component('form-googlemap', FormField)
})
