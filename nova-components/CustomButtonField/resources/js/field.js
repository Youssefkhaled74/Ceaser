import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-CustomButtonField', IndexField)
  app.component('detail-CustomButtonField', DetailField)
  app.component('form-CustomButtonField', FormField)
})
